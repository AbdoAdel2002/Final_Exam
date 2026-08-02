# Final Exam — SSL Certificates & Domain Setup

A Laravel-based system accompanied by SSL certificate generation scripts and automated domain/environment setup scripts.

## Overview

This project includes automated SSL certificate generation via PHP (`generate_certs.php`), domain administration scripts, and a Laravel web application foundation.

## Features

- Dynamic OpenSSL Certificate Authority (CA) & Server Certificate generation (`generate_certs.php`)
- Custom domain setup & administrative scripts (`setup_domain_admin.ps1`)
- Laravel 11 framework structure

## Tech Stack

- **PHP / Laravel**
- **OpenSSL**
- **PowerShell**

## Repository Files

- `generate_certs.php`: Script for RSA key generation and X.509 CSR signing.
- `setup_domain_admin.ps1`: Automation script for environment service configuration.
- `certificates/`: Directory containing generated `.crt`, `.key`, and `.csr` assets.
