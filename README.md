# Mini Wallet Application

A real-time wallet application built with Laravel 12, Vue 3, and Pusher for live balance updates and transaction notifications.

## Features

- ✅ User authentication with email/password
- ✅ Real-time balance display
- ✅ Money transfer with 1.5% commission fee
- ✅ Transaction history with pagination
- ✅ Real-time updates via Pusher (WebSocket)
- ✅ Beautiful modern UI with Tailwind CSS 4
- ✅ Session-based broadcasting authentication
- ✅ Vue 3 Composition API

## Technology Stack

- **Backend**: Laravel 12
- **Frontend**: Vue 3.5+ with Composition API
- **Build Tool**: Vite 7.0+
- **Styling**: Tailwind CSS 4.0+
- **Authentication**: Laravel Sanctum 4.2+
- **Real-time**: Pusher (pusher-php-server 7.2+, pusher-js 8.4+)
- **Database**: MySQL

## Installation & Setup

### 1. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 2. Environment Configuration

Just copy `.env.example` file to `.env` file, and update database connection details. The `.env.example` file is already configured with:
- Pusher credentials
- MySQL database
- Broadcasting set to Pusher

### 3. Database Setup

```bash
# Run migrations
php artisan migrate

# Seed test users
php artisan db:seed
```

### 4. Build Frontend Assets

```bash
# Development build
npm run dev

# Or production build
npm run build
```

### 5. Start Development Server

```bash
# In one terminal, start Laravel server
php artisan serve

# In another terminal (if using npm run dev), it will auto-start
# Or if you built for production, just use php artisan serve
```

### 6. Access the Application

Open your browser and visit: `http://localhost:8000`

## Demo Credentials

**User 1:**
- Email: `test@example.com`
- Password: `password`
- Starting Balance: $1,000.00

**User 2:**
- Email: `user2@example.com`
- Password: `password`
- Starting Balance: $500.00

## Testing Real-time Features

To test real-time updates:

1. Open two browser windows/tabs
2. Login as User 1 in the first window
3. Login as User 2 in the second window
4. Send money from User 1 to User 2 (receiver_id: 2)
5. Watch both windows update in real-time!

## API Endpoints

### Authentication
- `GET /login` - Login page
- `POST /login` - Process login
- `POST /logout` - Logout
- `GET /wallet` - Wallet dashboard (requires auth)

### API Routes (requires auth:sanctum)
- `GET /api/user` - Get authenticated user with balance
- `GET /api/transactions?page={page}` - Get paginated transactions
- `POST /api/transactions` - Create new transaction
  - Request: `{receiver_id: int, amount: decimal}`
  - Response: `{message, transaction, new_balance}`

### Broadcasting
- `POST /broadcasting/auth` - Authenticate private channel subscriptions


## How It Works

### Transaction Flow

1. User sends money via the form (receiver ID + amount)
2. Backend calculates 1.5% commission
3. Validates sender has sufficient balance
4. Deducts total (amount + fee) from sender
5. Credits amount to receiver
6. Creates transaction record
7. Broadcasts event to both users' private channels
8. Frontend receives event and updates UI in real-time

### Broadcasting Architecture

- Uses Pusher for WebSocket connections
- Each user has a private channel: `private-user.{userId}`
- Event: `transaction.completed`
- Session-based authentication for broadcast authorization
- No Bearer tokens needed for web app

### Commission Calculation

- Commission Rate: 1.5%
- Formula: `commission = amount * 0.015`
- Total Deduction: `amount + commission`
- Receiver gets the full `amount` (no deduction)


## Key Features Implemented

✅ Clean, modern UI with Tailwind CSS  
✅ Real-time updates  
✅ Smooth user experience  
✅ Proper error handling  
✅ Transaction integrity (atomicity via DB transactions)  
✅ Commission fee  
✅ Session-based broadcasting authentication  
✅ Pusher connection status indicator  