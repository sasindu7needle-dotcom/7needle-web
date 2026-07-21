# Persistent uploads on Hostinger (without S3)

The application stores admin content and uploaded images in a configurable
folder outside the Git deployment. Laravel serves the images through
`/uploads/{path}`, so no public symlink is required.

## 1. Create a persistent folder

Connect to Hostinger with SSH and replace `u123456789` with the account shown
by `pwd`:

```bash
mkdir -p /home/u123456789/7needle-persistent/media
chmod -R 775 /home/u123456789/7needle-persistent
```

The folder must be outside the repository/deployment directory and writable by
the PHP process.

## 2. Configure the production `.env`

```dotenv
PERSISTENT_STORAGE_PATH=/home/u123456789/7needle-persistent
```

`MEDIA_STORAGE_PATH` is optional. When omitted, images are stored in the
`media` subfolder shown above.

After changing `.env`, run from the application directory:

```bash
php artisan optimize:clear
php artisan config:cache
```

## 3. Migrate existing data once

Before the next redeploy, copy any images and JSON settings that still exist.
These commands do not overwrite files already in persistent storage:

```bash
cp -an uploads/. /home/u123456789/7needle-persistent/media/
find storage/app -maxdepth 1 -type f -name '*.json' \
  -exec cp -n {} /home/u123456789/7needle-persistent/ \;
```

Files already deleted by an earlier redeploy cannot be reconstructed from
their saved paths; restore those files from a backup or upload them again.

## 4. Deployment requirement

Do not delete `/home/u123456789/7needle-persistent` in the deploy script. Only
the Git application directory should be replaced. The `.env` must keep the
same absolute persistent path for every release.

If an upload returns a 500 error, verify the path and permissions with:

```bash
php artisan config:show site
php artisan config:show filesystems
ls -ld /home/u123456789/7needle-persistent{,/media}
```
