<?php

namespace App\Http\Controllers;

use App\Models\Notificacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificacionController extends Controller
{
   public function actualizarEstado(Request $request, Notificacion $notificacion)
{
    abort_unless(
        (int) $notificacion->user_id === (int) Auth::id(),
        404
    );
    $datos = $request->validate([
        'estado' => 'required|in:atendido,finalizado',
    ], [
        'estado.required' => 'Selecciona el estado de la notificación.',
        'estado.in' => 'El estado seleccionado no es válido.',
    ]);
    $notificacion->update([
        'estado' => $datos['estado'],
        'leida' => true,
    ]);
    $notificacion->load('user.voluntario');

    $voluntario = $notificacion->user?->voluntario;
    if ($voluntario) {
        $voluntario->update([
            'disponible' => $datos['estado'] === 'finalizado',
        ]);
    }

    return redirect()
        ->route('voluntario.inicio')
        ->with('success', 'El estado se actualizó correctamente.');
}

    public function destroy(Notificacion $notificacion)
    {
        abort_unless((int) $notificacion->user_id === (int) Auth::id(), 404);

        $notificacion->delete();

        return redirect()
            ->route('voluntario.inicio')
            ->with('success', 'La notificacion fue eliminada de tu lista.');
    }
}
