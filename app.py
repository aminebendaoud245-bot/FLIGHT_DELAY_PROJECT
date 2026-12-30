"""API de prédiction : lancer avec  python app.py"""
import json, joblib, pandas as pd
from flask import Flask, request, jsonify
from features import construire

ref = json.load(open("reference.json"))
prep = joblib.load("preprocesseur.joblib")
reg = joblib.load("modele_regression_final.joblib")
clf = {n: joblib.load(f"modele_{n}.joblib") for n in ("logistique", "arbre")}
app = Flask(__name__)

@app.post("/predict")
def predict():
    try:
        x = pd.DataFrame([construire(request.get_json(), ref, reg)])
    except (ValueError, KeyError, TypeError) as e:
        return jsonify(erreur=str(e)), 422
    z = prep.transform(x[list(prep.feature_names_in_)])
    p = {n: float(m.predict_proba(z)[0, 1]) for n, m in clf.items()}
    minutes = float(reg["pipeline"].predict(x[reg["colonnes_modele"]])[0])
    return jsonify(probability_delay=p["arbre"], probability_logistic=p["logistique"], predicted_delay=minutes)

if __name__ == "__main__":
    app.run(host="127.0.0.1", port=8000)
