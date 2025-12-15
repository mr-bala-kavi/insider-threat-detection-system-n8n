# 🛡️ Insider Threat Detection – PHP × n8n Workflow

A simple **role-based employee & manager login system** integrated with **n8n automation** to demonstrate **insider-threat detection**, **time-based access checks**, and **email alerting**.

This project is intended for **learning, demos, and proof-of-concepts**.

---

## 📌 Project Overview

The system captures **user activity events** from a PHP web application and sends them to **n8n via webhook**. n8n processes the event, applies **business-hour logic**, and triggers **email alerts** when suspicious activity is detected.

**Core idea:**

> Detect employee activity **outside working hours (9 AM – 5 PM)** and notify the manager automatically.

---

## 🧩 Architecture

```
Employee / Manager
        |
        v
PHP Web Application
        |
        v
n8n Webhook
        |
        v
JavaScript Processing (Time Logic)
        |
        v
IF Conditions
        |
        v
Email Alerts (Gmail)
```

---

## 🔄 n8n Workflow Logic

### Nodes Used

1. **Webhook (POST)**

   * Receives activity data from PHP

2. **IF – Payload Validation**

   * Ensures required fields exist

3. **Code (JavaScript)**

   * Extracts time from timestamp

4. **Code (JavaScript – Business Hours Check)**

   * Validates whether activity is between **09:00–17:00**

5. **IF – Working Hours**

   * `true` → normal activity
   * `false` → trigger alert

6. **Send Message (Gmail)**

   * Sends alert to manager/admin

---

## 🗄️ Database Schema

### Users Table

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('manager', 'employee') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Activity Logs Table

```sql
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(100),
    details TEXT,
    ip_address VARCHAR(50),
    user_agent TEXT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

---

## 📂 Project Structure

```
├── config.php              # Database configuration
├── db.sql                  # Database schema
├── login.php               # Login page
├── register.php            # Registration page
├── logout.php              # Logout handler
├── dashboard_employee.php  # Employee dashboard
├── dashboard_manager.php   # Manager dashboard
├── view_logs.php           # Activity log viewer
└── README.md               # Documentation
```

---

## 🔐 Role-Based Access

| Role     | Permissions                   |
| -------- | ----------------------------- |
| Employee | Login, personal dashboard     |
| Manager  | Dashboard, view activity logs |

---

## 🚨 Insider-Threat Detection Rules

| Condition                      | Action      |
| ------------------------------ | ----------- |
| Activity within 9 AM – 5 PM    | Allowed     |
| Activity outside working hours | Email alert |
| Invalid or missing data        | Email alert |

---

## ✉️ Alerts

* Implemented using **n8n Gmail node**
* Fully configurable (recipient, subject, body)
* Triggered only on suspicious conditions

---

## ⚠️ Security Disclaimer

This project is **not production-ready**.

Simplifications include:

* No MFA
* No rate limiting
* No encryption at rest
* No advanced threat correlation

---

## 🚀 Future Enhancements

* IP reputation checks (VirusTotal / AbuseIPDB)
* Geo-location anomaly detection
* User behavior baselining
* SIEM integration (ELK / Wazuh)
* AI-based anomaly detection

---

## 📜 License

MIT License — free to use for learning and demos.
