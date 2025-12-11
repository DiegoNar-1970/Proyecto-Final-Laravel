<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .header { text-align: center; border-bottom: 2px solid #3b82f6; padding-bottom: 10px; margin-bottom: 20px; }
        .status { font-weight: bold; font-size: 18px; color: #333; }
        .details { background-color: #f9fafb; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .footer { text-align: center; font-size: 12px; color: #888; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Clínica de Traumatología</h2>
        </div>
        
        <p>Hola, <strong>{{ $appointment->patient_name }}</strong>.</p>
        
        <p class="status">{{ $customMessage }}</p>

        <div class="details">
            <p><strong>Médico:</strong> {{ $appointment->doctor->name }}</p>
            <p><strong>Especialidad:</strong> {{ $appointment->doctor->specialty }}</p>
            <p><strong>Fecha:</strong> {{ $appointment->scheduled_at->format('d/m/Y') }}</p>
            <p><strong>Hora:</strong> {{ $appointment->scheduled_at->format('H:i') }}</p>
        </div>

        <p>Si tienes dudas, contáctanos.</p>

        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }}. Todos los derechos reservados.
        </div>
    </div>
</body>
</html>