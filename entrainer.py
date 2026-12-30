"""Entraîne les classifieurs (réglages de classification.py) et crée reference.json."""
import json, joblib, pandas as pd, numpy as np
from sklearn.linear_model import LogisticRegression
from sklearn.tree import DecisionTreeClassifier
from sklearn.preprocessing import StandardScaler
from sklearn.pipeline import make_pipeline
from sklearn.calibration import CalibratedClassifierCV
from sklearn.model_selection import train_test_split
from sklearn.metrics import roc_auc_score, brier_score_loss

d = pd.read_parquet("flights_test.parquet")
o = d.groupby("ORIGIN").first(); a = d.groupby("DEST").first()
ref = {"aeroports": {}, "routes": {}}
for k in set(o.index) | set(a.index):
    x = o.loc[k] if k in o.index else None; y = a.loc[k] if k in a.index else None
    ref["aeroports"][k] = [x.ETAT_ORIGINE if x is not None else y.ETAT_DEST,
        int(x.ORIGINE_HUB) if x is not None else 0, int(x.TRAFIC_ORIGINE) if x is not None else 0,
        int(y.DEST_HUB) if y is not None else 0, int(y.TRAFIC_DEST) if y is not None else 0]
d["DECAL"] = (d.CRS_ARR_TIME_MIN - d.CRS_DEP_TIME_MIN - d.CRS_ELAPSED_TIME + 720) % 1440 - 720
for k, r in d.groupby("ROUTE")[["DISTANCE","CRS_ELAPSED_TIME","DECAL"]].median().iterrows():
    ref["routes"][k] = [float(r.DISTANCE), float(r.CRS_ELAPSED_TIME), float(r.DECAL)]
json.dump(ref, open("reference.json","w"))

prep = joblib.load("preprocesseur.joblib")
X = prep.transform(d[list(prep.feature_names_in_)])
Xa, Xt, ya, yt = train_test_split(X, d.RETARD_15, test_size=0.2, stratify=d.RETARD_15, random_state=42)
modeles = {
  "logistique": make_pipeline(StandardScaler(), LogisticRegression(max_iter=1000, class_weight="balanced")),
  "arbre": DecisionTreeClassifier(max_depth=10, class_weight="balanced", random_state=42)}
for nom, m in modeles.items():
    # Calibration : le pourcentage affiché correspond à une fréquence réelle de retard
    c = CalibratedClassifierCV(m, method="isotonic", cv=3).fit(Xa, ya)
    p = c.predict_proba(Xt)[:,1]
    print(nom, "AUC", roc_auc_score(yt,p), "Brier", brier_score_loss(yt,p), "quantiles", np.quantile(p,[.5,.75,.9,.99]))
    joblib.dump(c, f"modele_{nom}.joblib", compress=3)
