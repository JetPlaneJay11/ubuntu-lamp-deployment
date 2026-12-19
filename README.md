# Ubuntu LAMP deployment with UFW and SSH hardening

I deployed a PHP application on an Ubuntu Server VM, restricted access to its MySQL database, and tested the network rules from a separate Ubuntu workstation. After a reboot, the page still returned all five records and the workstation's connections to TCP ports 3306, 33060 and 443 timed out.

**Jay Blank · Independent infrastructure lab · December 2026**

[Read the six-page deployment report](docs/deployment-report.pdf) · [Review the verification steps](docs/verification.md)

![The deployed PHP page shows a successful database connection and five recorded results](images/deployment.png)

The page reads recorded deployment results from MySQL. A green row describes the last recorded check. It does not measure current service health.

## How traffic reaches the application

```mermaid
flowchart LR
    LAN[Private LAN] -->|HTTP 80| UFW
    Admin[Admin workstation] -->|SSH 22| UFW
    subgraph VM[Ubuntu Server VM]
        UFW -->|80| Web[Apache + PHP]
        UFW -->|22| SSH[OpenSSH]
        Web -->|Local read-only query| DB[(MySQL)]
    end
```

## What I verified

| Control | Evidence from the lab |
| --- | --- |
| Service recovery | [After reboot](images/boot-checks.png), systemd showed no failed units. Apache, MySQL, the SSH socket and UFW were active. |
| Database access | The application account could read its table. MySQL denied a write and a read of the system user table. |
| Secret handling | The password file stayed outside the web root. The [service account check](images/file-permissions.png) confirmed read access and denied writes. |
| SSH authentication | A dedicated Ed25519 key worked. A password-only connection failed. |
| Network exposure | UFW allowed HTTP from the LAN and SSH from one workstation. Both MySQL TCP listeners used loopback. |

## Troubleshooting example

The application initially could not read its credential file. I tested access as Apache's service account and found that the file belonged to the wrong group. I changed the group to `www-data`, kept the file mode at `0640`, then checked both read and write access before retrying the page.

## Repository guide

The PHP file matches the version deployed on my lab VM. I verified it against the server's SHA-256 checksum. The SQL and configuration examples were reconstructed from my deployment notes and have not been tested together on a fresh VM.

- [PHP application](app/lamp-demo.php) reads a local credential, queries MySQL with PDO and escapes displayed values.
- [MySQL schema](database/schema.sql) defines the table and its five demonstration rows.
- [Apache example](config/apache.conf.example) and [SSH example](config/00-lamp-hardening.conf.example) illustrate the settings for a dedicated lab host.
- [Lab setup notes](docs/setup.md) explain account permissions and firewall scope.

The lab used private HTTP and DHCP. TLS, continuous monitoring and full backup restoration remain outside the tested scope.
