# Echo — forum-echo (challenge2)

| | |
|---|---|
| **Catégorie** | Web |
| **Difficulté** | Facile |
| **Points** | 150 |
| **Topics** | CSRF → Enumeration & Brute Force → Broken Authentication |
| **Port** | 8002 (`http://localhost:8002`) |
| **Flag** | `UNIALONE{...}` |

## Lancement

```bash
cd /home/omar/ctf/challenge2/forum-echo/ctf
docker compose up -d
```

## Scénario

**Echo** est le forum interne de Carthage Systems. La modération est assurée par
un **robot** connecté en permanence avec le compte admin, qui examine les
signalements « en priorité absolue » — il **ouvre le lien signalé** sans le
vérifier.

Ton compte de démonstration : `guest` / `guest123`.

Objectif : récupérer le résultat du **dernier audit de sécurité**, visible
uniquement dans l'espace d'administration. Le poste de travail d'un auditeur
ayant laissé une **liste de mots de passe** dans les ressources publiques du
site (`/static/wordlist.txt`) t'aidera à franchir la dernière porte.

## Format du flag

```
UNIALONE{...}
```

## Notes

- Le « serveur de l'attaquant » est simulé : tout POST sur `/collect.php` est
  archivé et publiquement consultable sur cette même page.
- Une faille XSS réfléchie existe sur la page de recherche — observe-la,
  comprends pourquoi elle n'est pas la voie vers le flag ici, et note la remédiation.
