"""Reconstruit les variables du modèle à partir des champs du formulaire."""
import pandas as pd
from pandas.tseries.holiday import USFederalHolidayCalendar

def construire(v, ref, reg):
    d = pd.Timestamp(v["date"])
    hd, md = map(int, v["depart"].split(":")); ha, ma = map(int, v["arrivee"].split(":"))
    o, a, cie = v["origine"], v["destination"], v["compagnie"]
    eo, ho, to, _, _ = ref["aeroports"].get(o, ["?", 0, 0, 0, 0])
    ea, _, _, hb, tb = ref["aeroports"].get(a, ["?", 0, 0, 0, 0])
    dep, arr = hd*60+md, ha*60+ma
    # Trajet connu : distance réelle et décalage horaire entre les deux aéroports
    r = ref["routes"].get(f"{o}_{a}")
    dist = r[0] if r else float(v.get("distance") or 0)
    duree = (arr - dep - (r[2] if r else 0)) % 1440
    if dist <= 0 or duree <= 0:
        raise ValueError("Trajet inconnu : saisissez la distance et vérifiez les heures.")
    feries = USFederalHolidayCalendar().holidays(d - pd.Timedelta(days=10), d + pd.Timedelta(days=10))
    x = dict(MOIS=d.month, JOUR_SEMAINE=d.dayofweek, WEEKEND=int(d.dayofweek >= 5),
        HEURE_DEPART=hd, HEURE_ARRIVEE=ha, HEURE_POINTE=int(hd in (6,7,8,16,17,18,19)),
        FERIE=int(d in feries), PERIODE_FERIEE=int(any(abs((d-f).days) <= 2 for f in feries)),
        CRS_DEP_TIME_MIN=dep, CRS_ARR_TIME_MIN=arr, DISTANCE=dist, CRS_ELAPSED_TIME=duree,
        VITESSE_PREVUE=dist/duree, MEME_ETAT=int(eo == ea), ORIGINE_HUB=ho, DEST_HUB=hb,
        TRAFIC_ORIGINE=to, TRAFIC_DEST=tb, AIRLINE_CODE=cie,
        SAISON=["Hiver","Hiver","Printemps","Printemps","Printemps","Ete","Ete","Ete","Automne","Automne","Automne","Hiver"][d.month-1],
        PERIODE_JOURNEE=["Nuit","Matin","Apres_midi","Soir"][hd//6],
        CATEGORIE_DISTANCE="Court" if dist <= 500 else "Moyen" if dist <= 1500 else "Long",
        ETAT_ORIGINE=eo, ETAT_DEST=ea, ORIGIN=o, DEST=a, ROUTE=f"{o}_{a}",
        ORIGIN_HEURE=f"{o}_{hd}", ORIGIN_MOIS=f"{o}_{d.month}", DEST_HEURE=f"{a}_{ha}", AIRLINE_HEURE=f"{cie}_{hd}")
    # Historiques fournis avec le modèle de régression
    defaut = (reg["prior"], reg["prior_taux"])
    for nom, table, cle in [("CIE","HIST_CIE",cie), ("AEROPORT","HIST_AEROPORT",o), ("TRAJET","HIST_TRAJET",f"{o}_{a}")]:
        x[f"HIST_{nom}_RETARD_MOYEN"], x[f"HIST_{nom}_TAUX_RETARD"] = reg["tables_hist"][table].get(cle, defaut)
    return x
