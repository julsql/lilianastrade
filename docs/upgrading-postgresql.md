# Upgrading PostgreSQL

A major PostgreSQL upgrade (e.g. 14 → 18) cannot reuse the old data directory: dump and restore.
Do it **before** merging into `main`, since the merge triggers the deployment.

```bash
# 1. Stop the app, then dump the old database
kubectl scale deploy/lilianastrade --replicas=0
kubectl exec <old-postgres-pod> -- pg_dump -U app -Fc app > lilianastrade.dump

# 2. Deploy postgres:18 with a NEW volume (the 18+ image mounts /var/lib/postgresql, not .../data)

# 3. Restore, then restart the app
kubectl exec -i <new-postgres-pod> -- pg_restore -U app -d app --no-owner < lilianastrade.dump
kubectl scale deploy/lilianastrade --replicas=1
```

Set `serverVersion=18` in `DATABASE_URL`. On startup, `doctrine:schema:update` only switches
`messenger_messages.id` to an identity column: the business tables are left untouched.

Locally, `docker compose` uses a new `db-data-18` volume: PostgreSQL 18 starts on a fresh database and
the old `db-data` volume (PostgreSQL 14) is left untouched.
