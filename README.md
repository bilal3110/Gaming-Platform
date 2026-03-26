# CashPot - Gaming Platform Management System

CashPot is a comprehensive, multi-level management system designed for gaming platforms. Built on Laravel 9, it provides a robust infrastructure for managing users, distributors, agents, and players, along with integrated game hosting and coin-based transactions.

## 🚀 Features

### 🏢 Multi-Level Hierarchy
- **Admin Dashboard:** Full control over the platform, including settings, banners, notifications, and distributor management.
- **Distributor Management:** Distributors can manage their own network of agents and handle coin recharges/redeems.
- **Agent Management:** Agents act as the direct link to players, managing player accounts and coin balances.
- **Player Interface:** A dedicated frontend for players to log in, view their balance, and play integrated games.

### 💰 Coin Wallet System
- **Recharge & Redeem:** Streamlined process for adding (recharge) or withdrawing (redeem) coins across all levels.
- **Transaction History:** Detailed logs for all recharge and redeem activities.
- **Real-time Balance:** Players can see their coin balance updated in real-time during gameplay.

### 🎮 Integrated Games
The platform comes pre-integrated with several popular games located in the `public/games/` directory:
- **Keno**
- **Legendary Panda**
- **Viking Jackpot**

### 📢 Dynamic Content Management
- **Banner Management:** Admins can upload and manage promotional banners for the game interface.
- **Notifications:** System-wide notifications managed by the Admin to keep users informed.
- **Settings:** Global configuration for games and platform behavior.

## 🛠️ Tech Stack

- **Backend:** Laravel 9 (PHP 8.1+)
- **Frontend:** Blade Templates, Vanilla CSS, JavaScript
- **Database:** MySQL / PostgreSQL
- **Authentication:** Multi-guard session-based authentication (Admin, Distributor, Agent, Player)
- **Tooling:** Composer, NPM, Vite

## 📥 Installation & Setup

Follow these steps to get the project running locally:

### 1. Clone the Repository
```bash
git clone https://github.com/bilal3110/Gaming-Platform.git
cd CashPot
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install JS dependencies
npm install
```

### 3. Environment Configuration
Copy the `.env.example` file to `.env` and configure your database settings:
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Setup
Ensure your MySQL server is running and create a database named `cashpot`. Then run the migrations:
```bash
php artisan migrate
```

### 5. Start the Application
```bash
# Start the Laravel development server
php artisan serve

# Build or watch assets (if using Vite)
npm run dev
```

The application will be accessible at `http://localhost:8000`.

## 🔐 Default Access (After Migration)
*Note: Since there is no default seeder, you will need to manually create an Admin account in the `admin` table to access the dashboard.*

- **Admin Login:** `/login/Page`
- **Player Login:** `/game/login`

## 📂 Project Structure
- `app/Http/Controllers`: Contains the logic for all 4 roles.
- `app/Models`: Database models for Admin, Agent, Player, etc.
- `resources/views`: Blade templates for the Admin dashboard and Frontend.
- `public/games`: Directory containing the game assets and entry points.

## 📄 License
This project is licensed under the MIT License.
