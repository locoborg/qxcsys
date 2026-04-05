# Quantum Exchange: Currency Exchange System (QXCSys)

**Quantum Exchange** is a high-precision, enterprise-grade web application prototype designed for currency exchange businesses managing multiple branches. Unlike traditional systems that only track total values, Quantum Exchange manages the "atomic" level of cash—tracking the exact quantities of individual bills and coins to ensure 100% accuracy between the digital system and the physical vault.

---

## 🚀 Key Modules

### 💵 Cashier Module
* **Precision Exchange:** Perform buy/sell operations with automated rate calculations.
* **Denomination Inventory:** Register the specific count of bills and coins for every transaction (e.g., 50x $20 USD, 10x $100 MXN).
* **Real-Time Balance:** Cashiers see their exact drawer contents at all times, categorized by currency and denomination.
* **Shift Integrity:** Secure login/logout flow with opening and closing balance verification.

### 🛡️ Admin & Supervisor Module
* **Multi-Center Oversight:** Monitor cashier data and transaction history in real-time across **1 to N** exchange centers.
* **Rate Management:** * Fetch **Live Public Trading Rates** for market reference.
    * Set custom **Internal Exchange Rates** and mark "Preferred" or "Excluded" currencies.
* **User Access Control (RBAC):** Manage users, permissions, and branch assignments from a centralized dashboard.

---

## 🛠️ Technical Overview

* **Architecture:** Designed to handle multiple distributed centers with a centralized database for transactional integrity.
* **Precision Tracking:** Optimized for financial accuracy, ensuring the "Actual Amount" always matches the physical inventory.
* **Live Integration:** Real-time updates for both administrative monitoring and currency market fluctuations.

---

## 📦 Getting Started

### Installation

1. **Clone the repository**
   ```bash
   git clone [https://github.com/innovawer/quantum-exchange.git](https://github.com/innovawer/quantum-exchange.git)
