# Lab setup notes

Use a dedicated, isolated Ubuntu 24.04 lab VM with Apache, PHP, the Apache PHP module, PDO MySQL, MySQL 8, OpenSSH and UFW. These examples assume local database access. Keep console access available while changing network policy.

1. On a fresh MySQL instance, review and run [schema.sql](../database/schema.sql) as an administrator. The script creates a new database and inserts five rows. It is intended for a single run.
2. Provision a new local account named `'lamp_user'@'localhost'` with a unique password using your database administration tool. Grant only `SELECT` on `lamp_demo.deployment_status` using the grant shown in the SQL comments. Check the resulting grants.
3. Place the password alone in `/etc/lamp-demo/db-password` using a protected editor. Set the directory to `root:www-data` mode `0750` and the file to `root:www-data` mode `0640`. Keep all credentials out of Git and screenshots.
4. Copy only [lamp-demo.php](../app/lamp-demo.php) into the Apache document root. Review the Apache example for the selected site. Test the configuration before reloading Apache and open the PHP page from the workstation.
5. Confirm key login in a second session before changing SSH authentication. Keep the first session open, review the SSH example, validate with `sudo sshd -t` and verify effective settings with `sudo sshd -T`. Retest with a new connection after a reload.
6. In UFW, allow TCP 22 from the current admin workstation address and TCP 80 from the private LAN subnet before enabling default-deny inbound filtering. Allow outbound traffic. Check both DHCP leases after a reboot. A changed admin address may prevent SSH access.
7. Follow the [verification checklist](verification.md). For a public deployment, plan HTTPS, address management, monitoring, updates and tested restores separately.
