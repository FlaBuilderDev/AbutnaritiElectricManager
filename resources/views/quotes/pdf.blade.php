<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Presupuesto {{ $quote->number ?? sprintf('%04d', $quote->id) }}</title>

    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            margin: 30px 40px;
            color: #111827;
        }

        h2 {
            font-size: 14px;
            margin: 25px 0 8px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
        }

        .header {
            width: 100%;
            margin-bottom: 40px;
        }
        
        .header table { width: 100%; border: none; }
        .header td { border: none; padding: 0; vertical-align: top; }

        .company-block img {
            width: 120px;
            margin-bottom: 15px;
            display: block;
        }

        .company-text {
            font-size: 12px;
            line-height: 1.4;
        }

        /* Tabla de productos */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .items-table th {
            background-color: #f3f4f6;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: left;
            padding: 8px;
            border-bottom: 1px solid #000;
        }

        .items-table td {
            padding: 8px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 11px;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .total-row td {
            font-weight: bold;
            font-size: 14px;
            border-top: 2px solid #000;
            background-color: #f9fafb;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
            padding: 20px;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>

    {{-- Encabezado con logo y datos de la empresa --}}
    <div class="header">
        <table width="100%">
            <tr>
                <td width="60%">
                    <div class="company-block">
                        @if(!empty($logoPath))
                            <img src="{{ $logoPath }}" alt="Logo">
                        @endif
                        
                        <div class="company-text">
                            <strong>Abutnariti Web & Electric</strong><br>
                            abutnariti@gmail.com<br>
                            +34 600 000 123<br>
                            Calle Ejemplo 123, Madrid
                        </div>
                    </div>
                </td>
                
                <td width="40%" class="text-right">
                    <h1 style="margin: 0; font-size: 24px; color: #2563eb;">PRESUPUESTO</h1>
                    <p style="font-size: 14px; margin-top: 5px;">
                        <strong>Nº:</strong> #{{ $quote->number }}<br>
                        <strong>Fecha:</strong> {{ \Carbon\Carbon::parse($quote->date)->format('d/m/Y') }}
                    </p>
                </td>
            </tr>
        </table>
    </div>

    {{-- Datos del cliente --}}
    <div style="margin-bottom: 30px; background: #f9fafb; padding: 15px; border-radius: 5px;">
        <h3 style="margin-top: 0; margin-bottom: 10px; font-size: 12px; text-transform: uppercase; color: #6b7280;">Cliente</h3>
        <strong style="font-size: 14px;">{{ optional($quote->client)->name ?? 'Cliente General' }}</strong><br>
        @if(optional($quote->client)->address)
            {{ $quote->client->address }}<br>
        @endif
        @if(optional($quote->client)->tax_id)
            CIF/NIF: {{ $quote->client->tax_id }}<br>
        @endif
        {{ optional($quote->client)->email }}
    </div>

    {{-- Tabla de líneas del presupuesto --}}
    <div class="section">
        <table class="items-table">
            <thead>
                <tr>
                    <th width="50%">Descripción</th>
                    <th width="10%" class="text-center">Cant.</th>
                    <th width="15%" class="text-right">Precio</th>
                    <th width="15%" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quote->items as $item)
                    <tr>
                        <td>{{ $item->description }}</td>
                        <td class="text-center">{{ number_format($item->quantity, 2, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($item->price, 2, ',', '.') }}€</td>
                        <td class="text-right">{{ number_format($item->total, 2, ',', '.') }}€</td>
                    </tr>
                @endforeach

                <tr>
                    <td colspan="3" class="text-right" style="border: none; padding-top: 15px;">Base Imponible:</td>
                    <td class="text-right" style="border: none; padding-top: 15px;">{{ number_format($quote->total, 2, ',', '.') }}€</td>
                </tr>

                <tr>
                    <td colspan="3" class="text-right" style="border: none;">IVA (21%):</td>
                    <td class="text-right" style="border: none;">{{ number_format($quote->total * 0.21, 2, ',', '.') }}€</td>
                </tr>

                <tr class="total-row">
                    <td colspan="3" class="text-right" style="font-size: 14px; border-top: 2px solid #000;">TOTAL A PAGAR:</td>
                    <td class="text-right" style="font-size: 16px; color: #2563eb; border-top: 2px solid #000;">
                        {{ number_format($quote->total * 1.21, 2, ',', '.') }}€
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Notas adicionales --}}
    @if($quote->notes)
        <div style="margin-top: 40px; padding: 10px; border-left: 4px solid #2563eb; background-color: #f0f9ff;">
            <strong>Notas / Condiciones:</strong><br>
            <span style="font-size: 11px; color: #555;">{{ $quote->notes }}</span>
        </div>
    @endif

    {{-- Línea de firma --}}
    <div style="margin-top: 60px;">
        <table width="100%" style="border: none;">
            <tr>
                <td width="50%" style="border: none;"></td>
                <td width="50%" style="border: none; text-align: center;">
                    <div style="border-top: 1px solid #000; padding-top: 10px; width: 80%; margin: 0 auto;">
                        <span style="font-size: 10px; color: #666; text-transform: uppercase;">Firma y Aceptación del Cliente</span>
                        <br><br><br> </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Footer fijo --}}
    <div class="footer">
        Impuestos incluidos según normativa vigente. Formas de pago a convenir.<br>
        Oferta válida durante 30 días. | Gracias por su confianza.
    </div>

</body>
</html>