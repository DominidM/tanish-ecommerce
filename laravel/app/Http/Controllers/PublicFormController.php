<?php

namespace App\Http\Controllers;

use App\Models\FormSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PublicFormController extends Controller
{
    public function contact(Request $request): RedirectResponse
    {
        $attributes = [
            'nombres' => 'nombres',
            'apellidos' => 'apellidos',
            'telefono' => 'teléfono',
            'correo' => 'correo electrónico',
            'tipo' => 'tipo de consulta',
            'descripcion' => 'descripción',
        ];

        $data = $request->validate([
            'nombres' => ['required', 'string', 'max:120'],
            'apellidos' => ['required', 'string', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'correo' => ['required', 'email', 'max:160'],
            'tipo' => ['required', Rule::in(['Consulta general', 'Pedido', 'Disponibilidad', 'Precios', 'Otro'])],
            'descripcion' => ['required', 'string', 'max:2000'],
        ], $this->messages(), $attributes);

        FormSubmission::create([
            'type' => 'contacto',
            'name' => trim($data['nombres'].' '.$data['apellidos']),
            'email' => $data['correo'],
            'phone' => $data['telefono'] ?? null,
            'payload' => $data,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('contacto')
            ->with('status', 'Mensaje enviado. Te responderemos pronto.');
    }

    public function claim(Request $request): RedirectResponse
    {
        $attributes = [
            'nombres' => 'nombres',
            'apellidos' => 'apellidos',
            'doc_tipo' => 'tipo de documento',
            'doc_numero' => 'número de documento',
            'telefono' => 'teléfono',
            'correo' => 'correo electrónico',
            'direccion' => 'dirección',
            'departamento' => 'departamento',
            'tipo_tramite' => 'tipo de trámite',
            'fecha_compra' => 'fecha de compra',
            'pedido' => 'número de pedido',
            'producto' => 'producto o servicio',
            'monto' => 'monto reclamado',
            'canal' => 'canal de compra',
            'medio_respuesta' => 'medio de respuesta',
            'detalle' => 'detalle del reclamo',
            'solucion' => 'solución solicitada',
            'declaracion' => 'declaración de veracidad',
        ];

        $data = $request->validate([
            'nombres' => ['required', 'string', 'max:120'],
            'apellidos' => ['required', 'string', 'max:120'],
            'doc_tipo' => ['required', Rule::in(['DNI', 'CE', 'Pasaporte', 'RUC'])],
            'doc_numero' => ['required', 'string', 'max:40'],
            'telefono' => ['required', 'string', 'max:30'],
            'correo' => ['required', 'email', 'max:160'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'departamento' => ['nullable', 'string', 'max:120'],
            'tipo_tramite' => ['required', Rule::in(['Reclamo', 'Queja'])],
            'fecha_compra' => ['nullable', 'date'],
            'pedido' => ['nullable', 'string', 'max:60'],
            'producto' => ['required', 'string', 'max:255'],
            'monto' => ['nullable', 'numeric', 'min:0'],
            'canal' => ['nullable', Rule::in(['Tienda en línea', 'WhatsApp', 'Tienda física', 'Otro'])],
            'medio_respuesta' => ['required', Rule::in(['Correo electrónico', 'Teléfono', 'WhatsApp'])],
            'detalle' => ['required', 'string', 'max:3000'],
            'solucion' => ['required', 'string', 'max:2000'],
            'declaracion' => ['accepted'],
        ], $this->messages(), $attributes);

        $year = (int) now()->year;
        $sequence = FormSubmission::query()
            ->where('type', 'reclamo')
            ->whereYear('created_at', $year)
            ->count() + 1;
        $reference = sprintf('%d-%04d', $year, $sequence);

        FormSubmission::create([
            'type' => 'reclamo',
            'reference' => $reference,
            'name' => trim($data['nombres'].' '.$data['apellidos']),
            'email' => $data['correo'],
            'phone' => $data['telefono'],
            'payload' => $data,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('reclamaciones')
            ->with('status', 'Reclamo registrado · Referencia '.$reference);
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'email' => 'El campo :attribute debe ser un correo válido.',
            'max' => 'El campo :attribute es demasiado largo.',
            'numeric' => 'El campo :attribute debe ser numérico.',
            'date' => 'El campo :attribute debe ser una fecha válida.',
            'in' => 'El campo :attribute contiene una opción no válida.',
            'accepted' => 'Debes confirmar la declaración de veracidad.',
        ];
    }
}
