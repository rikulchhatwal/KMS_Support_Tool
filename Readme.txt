
# KMS\_Support\_Tool – Punjab State Civil Supplies Corporation Limited (PUNSUP)

## 📌 Overview

**KMS\_Support\_Tool** is a backend and reporting solution for **Punjab State Civil Supplies Corporation Limited (PUNSUP)** to manage **Paddy Procurement, Lifting, and Rice Milling Operations** during the Kharif Marketing Season (KMS).
It is built on a **legacy PHP 5.6 & MySQL 5.7** stack, optimized for Apache-based WAMP/XAMPP environments, and supports the operational workflow from **purchase centers → mandis → milling → rice delivery**.

The system provides:

* Paddy procurement tracking from **Purchase Centers → Mandis → Lifting**.
* Rice milling management linked with millers and milling centers.
* Real-time reporting for operational and audit purposes.

---

## 📂 Modules & Database Structure

### **Procurement & Lifting**

* **purchase\_status** – Daily paddy procurement, lifting, arrivals, and farmer count.
* **lifting\_status** – Paddy lifted from mandis with truck details.

### **Milling & Rice Delivery**

* **miller\_info** – Registered millers with capacity & storage info.
* **milling\_center\_info** – Milling center master data.
* **milling\_status** – Daily rice delivery and DoC updates.

### **Masters**

* **mandi\_info** – Mandi details linked to purchase/milling centers.
* **purchase\_center\_info** – Procurement center master list.

---

## ⚙️ Technology Stack

* **Backend:** PHP 5.6 (Full PHP tags, procedural style)
* **Database:** MySQL 5.7 (No window functions, compatible queries)
* **Server:** Apache (WAMP/XAMPP)
* **Frontend:** HTML, Bootstrap, minimal JavaScript
* **Reports:** TCPDF/FPDF (PDF generation), CSV Export

---

## 📜 Features

* **Real-time paddy procurement entry** with verification.
* **Lifting status tracking** for paddy from mandi to millers.
* **Milling status tracking** from paddy arrival to rice delivery.
* **Location-linked data** for Mandis, Purchase Centers, and Milling Centers.
* **Role-based access** for district, mandi, and head office users.
* **Reports:**

  * Daily/Monthly paddy procurement
  * Lifting summaries
  * Milling and rice delivery reports

---

## 🔄 KMS Workflow Diagram

```mermaid
flowchart LR
    PC[Purchase Center] --> Mandi[Mandi Procurement]
    Mandi -->|Daily Entry| PS[Purchase Status]
    PS --> Lifting[Lifting Status]
    Lifting --> Miller[Miller Info]
    Miller --> Milling[Milling Status]
    Milling --> RiceDelivery[Rice Delivery to FCI/Storage]
```

---

## 🗄 Database Relationship Diagram

```mermaid
erDiagram
    purchase_center_info ||--o{ mandi_info : "linked by pcid"
    mandi_info ||--o{ purchase_status : "linked by mid as rid"
    mandi_info ||--o{ lifting_status : "linked by mid as rid"
    lifting_status ||--o{ miller_info : "linked by mid"
    miller_info ||--o{ milling_status : "linked by mid as rid"
    milling_center_info ||--o{ miller_info : "linked by mcid"
    
    purchase_center_info {
        int pcid PK
        string pur_center
        int did
    }
    mandi_info {
        int mid PK
        string mandi_name
        int pcid FK
        int mcid FK
    }
    purchase_status {
        int id PK
        int rid FK
        decimal day_pur
        date date
    }
    lifting_status {
        int lid PK
        int rid FK
        decimal day_lif
        date date
    }
    miller_info {
        int mid PK
        string miller_name
        int mcid FK
    }
    milling_center_info {
        int mcid PK
        string mill_center
        int did
    }
    milling_status {
        int id PK
        int rid FK
        decimal rice_delv
        date date
    }
```

---

## 🚀 Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/your-org/KMS_Support_Tool.git
   ```
2. Configure database connection in **`db_connect.php`**.
3. Import SQL schema from `sql/` folder into MySQL 5.7.
4. Place the project inside Apache’s `htdocs/` or `www/` directory.
5. Access via browser:

   ```
   http://localhost/KMS_Support_Tool/
   ```

---

## 🛠 Development Notes

* All SQL queries are optimized for MySQL 5.7 (no CTEs or window functions).
* Uses **AUTO\_INCREMENT** keys for indexing.
* Enforces **unique constraints** for data integrity (e.g., mandi-date uniqueness).
* Compatible with both **district-level** and **centralized** deployments.

---

## 📄 License

This project is internal to **PUNSUP** and is not for public distribution.

---