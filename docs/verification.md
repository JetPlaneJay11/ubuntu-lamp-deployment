# Verification checklist

The [report](deployment-report.pdf) records the original lab results. Use this checklist for a fresh run and keep its results separate from the original evidence.

## On the server

```bash
systemctl --failed
systemctl is-active apache2 mysql ssh.socket ufw
sudo apache2ctl configtest
php -l /var/www/html/lamp-demo.php
sudo mysqladmin ping
sudo ufw status verbose
sudo ss -lntp
sudo -u www-data test -r /etc/lamp-demo/db-password && echo "Read access confirmed"
sudo -u www-data test ! -w /etc/lamp-demo/db-password && echo "Write access denied"
```

Expect zero failed units, four active results, clean syntax checks and a responsive MySQL server. Confirm that the MySQL listeners on TCP 3306 and 33060 bind only to loopback. Confirm both credential checks produce their expected messages.

## From the authorized workstation

- Load the application over HTTP. Confirm that the database query succeeds and returns all five rows.
- Open a new key-authenticated SSH session. Keep console access available while checking that password-only access fails.
- Recheck the three restricted ports on the lab server after reboot. The original workstation attempts timed out. Earlier matching UFW block logs supported the firewall result. A timeout alone cannot identify where traffic was dropped.

The SSH source restriction was checked in the firewall configuration. A second, unauthorized source host was outside this test.
