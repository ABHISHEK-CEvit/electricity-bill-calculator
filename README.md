# Electricity Bill Calculator

A simple PHP-based web application that calculates an electricity bill based on the number of units consumed.

## Features

* Accepts electricity units consumed as input
* Calculates the bill using different unit slabs
* Displays validation errors for invalid input
* Shows the calculated bill in Indian Rupees (₹)
* Uses Bootstrap 5 for a responsive and clean user interface

## Electricity Tariff

| Units Consumed |       Rate |
| -------------- | ---------: |
| 0–50           | ₹3.50/unit |
| 51–150         | ₹4.00/unit |
| 151–250        | ₹5.20/unit |
| Above 250      | ₹6.50/unit |

## Technologies Used

* PHP
* HTML5
* Bootstrap 5
* WampServer
* Git & GitHub

## How to Run

### 1. Install WampServer

Make sure WampServer is installed and running.

### 2. Place the project in the WAMP directory

Copy the project folder to:

```text
C:\wamp64\www\
```

The structure should look like:

```text
C:\wamp64\www\electricity\
├── index.php
└── README.md
```

### 3. Start WampServer

Make sure the WampServer icon is green, indicating that the required services are running.

### 4. Open the application

Open your browser and visit:

```text
http://localhost/electricity/
```

## Example

For **100 units**:

```text
First 50 units  = 50 × ₹3.50 = ₹175
Next 50 units   = 50 × ₹4.00 = ₹200

Total Bill = ₹375.00
```

## Project Structure

```text
electricity/
│
├── index.php      # Main PHP application
└── README.md      # Project documentation
```

## Author

Abhishek Jadhav
