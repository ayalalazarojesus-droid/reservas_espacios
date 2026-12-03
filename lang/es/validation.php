<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser texto.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'numeric' => 'El campo :attribute debe ser numérico.',
    'decimal' => 'Ingresa un importe con hasta dos decimales.',
    'in' => 'Selecciona una opción válida para :attribute.',
    'exists' => 'El valor seleccionado para :attribute no está disponible.',
    'email' => 'Ingresa un correo electrónico válido.',
    'unique' => 'El valor de :attribute ya está registrado.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'current_password' => 'La contraseña actual es incorrecta.',
    'date_format' => 'El campo :attribute debe tener el formato :format.',
    'after' => 'El campo :attribute debe ser posterior a :date.',
    'after_or_equal' => 'Selecciona la fecha de hoy o una posterior.',
    'min' => [
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string' => 'El campo :attribute requiere al menos :min caracteres.',
    ],
    'max' => [
        'numeric' => 'El campo :attribute admite un máximo de :max.',
        'string' => 'El campo :attribute admite hasta :max caracteres.',
    ],
    'attributes' => [
        'email' => 'correo electrónico', 'name' => 'nombre', 'password' => 'contraseña',
        'hora_apertura' => 'hora de apertura', 'hora_cierre' => 'hora de cierre',
        'hora_inicio' => 'hora de inicio', 'hora_fin' => 'hora de fin',
        'ubicacion' => 'ubicación', 'observacion' => 'observación',
    ],
];
