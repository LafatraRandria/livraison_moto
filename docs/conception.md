# Conception

## Regles de gestion
1. Un livreur garde la meme moto toute la journee ; il peut en changer le lendemain.
2. Pas deux tournees en meme temps pour une moto ou un livreur ; la fin est apres le debut.
3. Pas de tournee avec une moto en panne.
4. La distance depend du couple (depôt, zone) ; les km comptent l'aller simple.
5. Versement du jour = total des recettes de la moto. Salaire : 25 % si versement >= minimum, sinon 8 %.
6. Pourcentages et minimum ont une date d'application, à partir d'aujourd'hui.
7. Taux de panne = jours de panne du mois / 25, plafonne à 100 %.

## MCD (cardinalites)
- MOTO (0,n) — effectue — (1,1) TOURNEE (1,1) — assuree par — (0,n) LIVREUR
- TOURNEE (1,1) — suit — (0,n) TRAJET ; TRAJET relie DEPOT (0,n) et ZONE (0,n)
- MOTO (0,n) PANNE ; MOTO (0,n) VERSEMENT_MINIMUM ; REGLE_SALAIRE est un parametre general

## MLD
- moto(**id**, immatriculation, modele)
- livreur(**id**, nom, prenom, telephone)
- depot(**id**, nom, adresse)
- zone_livraison(**id**, nom)
- trajet(**id**, #depot_id, #zone_id, distance_km)
- tournee(**id**, #moto_id, #livreur_id, #trajet_id, date_debut, date_fin, montant_recette, montant_carburant)
- panne_moto(**id**, #moto_id, date_debut, date_fin, motif)
- versement_minimum(**id**, #moto_id, montant, date_effet)
- regle_salaire(**id**, taux_haut, taux_bas, date_effet)
