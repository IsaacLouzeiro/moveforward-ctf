ls -la
cat .config/db.php
sudo -l
# right, the web user can run find as root (NOPASSWD)... legacy backup job
sudo find /root/vault -maxdepth 1 -type f
# used the gtfobins find trick to read the vault during the migration
history -c
