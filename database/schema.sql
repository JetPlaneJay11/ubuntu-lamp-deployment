-- For a fresh lab database only. Run as a database administrator.
CREATE DATABASE lamp_demo CHARACTER SET utf8mb4;
USE lamp_demo;
CREATE TABLE deployment_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    component VARCHAR(50) NOT NULL,
    status VARCHAR(50) NOT NULL
);
INSERT INTO deployment_status (component, status) VALUES
    ('Linux', 'Operational'),
    ('Apache', 'Operational'),
    ('MySQL', 'Operational'),
    ('PHP', 'Operational'),
    ('UFW Firewall', 'Operational');

-- Create lamp_user@localhost separately. Keep its password outside this file.
-- Then run the following grant as the administrator.
-- GRANT SELECT ON lamp_demo.deployment_status TO 'lamp_user'@'localhost';
