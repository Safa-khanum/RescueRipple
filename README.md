# RescueRipple

RescueRipple is a fast, browser-based SOS alert web app built for instant emergency communication without installation. The platform captures real-time GPS location and sends structured distress details to a secure, centralized admin dashboard for rapid ground response.

The project is designed to be lightweight, accessible on any device, and quick to open in high-stress situations. It generates a clickable map navigation link to enable accurate tracking and faster rescue coordination.

## 🚀 Overview

RescueRipple is a minimal emergency alert system featuring:
- One-tap SOS alert trigger
- Live GPS location capture through browser permissions
- Sends contact details, message, timestamp, and map link to server
- Real-time alert monitoring dashboard
- Secure data stored in MySQL database
- Option to delete resolved alerts
- No installation required, runs in any browser

This project demonstrates how a simple web interface can function as a life-saving alert layer with centralized response monitoring.

## ✨ Features

1. **Location Capture**
- Uses browser geolocation services to fetch latitude and longitude.
- Converts live coordinates into a clickable map URL for navigation.

2. **Alert Communication**
- Sends structured JSON alert packets to backend asynchronously.
- Prevents UI reload for faster user interaction.

3. **Admin Monitoring**
- Protected dashboard access via login.
- Displays alerts in reverse chronological order.
- Allows deletion of alerts once resolved.

4. **Notification Backup**
- Every alert is logged into a local text file to simulate a notification layer.

## 📁 Project Structure
├── index.html / home page
├── sos_handler.php / API endpoint
├── dashboard.php / alert monitoring panel
└── sms_log.txt / alert log backup (simulation)


## 🛠 Installation & Setup

1. **Server Setup (Development Phase)**
- Use Apache server with PHP support.
- Enable MySQL or MariaDB for data storage.
- Local server stacks like XAMPP can be used for testing.

2. **Database Setup**
- Create a database named `women_safety`.
- Create a table named `alerts` with fields:
  - `id`, `name`, `phone`, `location`, `message`, `created_at`.

3. **Run the Application**
- Open the project folder in server environment.
- Launch the home page in browser.
- Grant location permission when SOS is triggered for GPS capture.

## ✅ Practical Benefits
- Device-independent access
- Ultra-fast loading time
- Accurate live location sharing
- Centralized alert monitoring
- Easy to use under panic situations

## ⚠ Known Constraints
- Requires internet connection
- Depends on browser permission for GPS
- SMS is simulated, not real-time

## 🔮 Future Scope
- Real SMS gateway integration
- HTTPS encryption
- Multi-responder mapping
- AI-based alert tagging

## 🧑‍💻 Author
Safakhanum — Developed as a personal safety web prototype with UI-centered emergency design.

