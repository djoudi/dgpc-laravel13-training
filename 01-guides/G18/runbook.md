# Runbook GESTOCK
1. Identifier le périmètre et la release ; préserver les preuves.
2. Vérifier /up et une lecture métier autorisée. Ne pas confondre santé HTTP et santé DB.
3. 502/504 : vérifier Nginx, FPM, socket, saturation et journaux ; 419 : cookies, session, CSRF et proxy ; 500 : exception corrélée ; 403 : politique et périmètre ; 422 : validation.
4. DB : vérifier pg_isready puis connexion authentifiée et privilèges. Queue : vérifier workers et jobs échoués, sans relance globale.
5. Proposer une correction minimale, obtenir l’autorisation et tester en staging. Sauvegarder avant modification persistante.
6. Vérifier disponibilité, lecture et invariants métier ; surveiller les erreurs. Si échec, appliquer le rollback approuvé compatible avec le schéma.
7. Documenter RCA et actions préventives dans incident-template.md.

Ne jamais vider les tables, supprimer les logs, désactiver CSRF ou TLS, changer APP_KEY ou appliquer chmod 777 pour dépanner.
