# 🏨 StaycationKuy API (Hotel Booking System)

A robust RESTful API for hotel room reservations, featuring advanced date-range availability logic to prevent double bookings.

## 🚀 Key Technical Features

### 📅 Advanced Availability Logic
* **Overlap Detection**: Implements the "Golden Formula" (`Start < End && End > Start`) to accurately filter available rooms within a specific date range.
* **Query Scopes**: Encapsulates complex SQL logic within Laravel Models for cleaner Controllers.

### 💰 Automated Pricing Engine
* **Dynamic Calculation**: Automatically calculates total price based on check-in/out dates using Carbon `diffInDays()`.
* **Atomic Transactions**: Uses `DB::transaction` and `lockForUpdate` to ensure data integrity during the booking process.

### 🛡️ Validation & Safety
* **Date Validation**: Strict rules ensuring check-out is always after check-in, and dates cannot be in the past.
* **Concurrency Handling**: Prevents race conditions where two users try to book the same last room simultaneously.

## 🛠️ Tech Stack
* **Framework**: Laravel 12
* **Database**: MySQL
* **Tools**: Postman, Carbon Library

## 🧪 Key Endpoints
* `GET /api/rooms?check_in=...&check_out=...` (Search Available Rooms)
* `POST /api/bookings` (Create Booking with Double-Check Logic)
* `GET /api/bookings` (View User History)