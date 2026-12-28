# Security Policy

## Supported Versions

We provide security fixes for the code in the default branch only. This repository does not publish versioned releases.

| Branch / Release | Supported          |
| --------------- | ------------------ |
| `main` (latest) | :white_check_mark: |
| Older commits   | :x:                |

## Reporting a Vulnerability

Please report security vulnerabilities via GitHub Security Advisories (Security tab → "Report a vulnerability").

We will acknowledge reports within 72 hours and provide status updates as we investigate.

If you believe you have found a non-sensitive bug that does not pose a security risk, please open a standard GitHub issue instead.

### Contact Form Configuration

Set the `RECAPTCHA_SECRET_KEY` environment variable for the PHP runtime. As an alternative, create an untracked `config.local.php` that returns an array containing a `recaptcha_secret_key` value; never commit this secret. The previously embedded reCAPTCHA secret must be rotated in the Google reCAPTCHA console and replaced in the deployment configuration.
