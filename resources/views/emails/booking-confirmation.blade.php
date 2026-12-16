<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f6f9; padding: 25px;">
    <div style="max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 10px;">

        <h1 style="color: #2563eb;">RentalEase</h1>

        <h2>Booking Confirmation!</h2>

        <p>Hello {{ $booking->user->name }},</p>

        <p>Your bike booking has been successfully received. Here are your booking details:</p>

        <hr>

        <p><strong>Bike:</strong> {{ $booking->bike->name }}</p>
        <p><strong>Start Date:</strong> {{ $booking->start_date }}</p>
        <p><strong>End Date:</strong> {{ $booking->end_date }}</p>
        <p><strong>Total Amount:</strong> ₹{{ number_format($booking->total_amount, 2) }}</p>
        <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>

        <hr>

        <p>Thank you for choosing RentalEase!</p>
        <p>Happy riding! 🛵</p>

    </div>
</body>
</html>
