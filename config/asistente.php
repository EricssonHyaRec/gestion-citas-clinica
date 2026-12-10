<?php
///////////////Aquí se ajusta el vocabulario sin tocar código.


return [
    'ia_activa' => env('ASISTENTE_IA', true), // apagar con ASISTENTE_IA=false
    'contexto_centro' => env('CONTEXTO_CENTRO', 'Atención por citas en el módulo de admisión. Servicios: Medicina General y Odontología. (EDITE este texto con los horarios, requisitos y dirección reales del centro.)'),
    'consentimiento_version' => '1.1', // se cambia al modificar el texto del consentimiento
    'umbral' => 2, // puntaje mínimo para reconocer una intención

    // Pesos por raíz de palabra; "frases" son expresiones regulares sobre el texto normalizado (sin tildes).
    'intenciones' => [
        'solicitar' => ['stems' => ['solicit' => 3, 'reserv' => 3, 'agend' => 3, 'sacar' => 3, 'pedir' => 3,
            'program' => 2, 'turno' => 2, 'necesit' => 1, 'quier' => 1, 'quisier' => 1, 'cita' => 1, 'atenc' => 1, 'consult' => 1]],
        'cancelar' => ['stems' => ['cancel' => 4, 'anul' => 4, 'elimin' => 3, 'desist' => 3, 'cita' => 1],
            'frases' => ['/\bya no voy\b/', '/\bno podre (asistir|ir)\b/', '/\bno puedo (asistir|ir)\b/']],
        'reprogramar' => ['stems' => ['reprogram' => 5, 'reagend' => 5, 'cambi' => 2, 'mover' => 2, 'posterg' => 3, 'adelant' => 3, 'cita' => 1],
            'frases' => ['/\botra fecha\b/', '/\botro dia\b/', '/\bnueva fecha\b/']],
        'consultar' => ['stems' => ['consultar' => 3, 'consulto' => 3, 'tengo' => 2, 'cuando' => 2, 'estado' => 2, 'revis' => 2, 'mis' => 1, 'cita' => 1]],
        'informacion' => ['stems' => ['requisit' => 3, 'horari' => 3, 'atiend' => 3, 'direcci' => 3, 'ubic' => 3, 'document' => 2,
            'costo' => 2, 'precio' => 2, 'cuanto' => 2, 'informac' => 3], 'frases' => ['/\bque necesito\b/']],
        'humano' => [
    'stems' => [
        'personal' => 3,
        'operador' => 3,
        'asesor' => 3,
        'recepci' => 3,
        'admision' => 3,
        'humano' => 3,
        'hablar' => 1
    ],
    'frases' => [
        '/\bhablar con (una )?persona\b/',
        '/\bquiero una persona\b/',
        '/\bcomunicarme con (una )?persona\b/'
    ]
],
        'saludo' => ['stems' => ['hola' => 3, 'buenas' => 3, 'buenos' => 3, 'menu' => 3, 'ayuda' => 2, 'inicio' => 2, 'opciones' => 2]],
        'despedida' => ['stems' => ['gracias' => 3, 'adios' => 3, 'chau' => 3], 'frases' => ['/\bhasta luego\b/']],
    ],

    // RF-14: palabras que activan la abstención clínica
    'clinico' => ['dolor', 'duele', 'fiebre', 'tos', 'sangr', 'vomit', 'mareo', 'diarrea', 'sintom', 'diagnost',
        'medicament', 'pastill', 'recet', 'tratamient', 'infecc', 'alergi', 'herid', 'emergenc', 'urgenc', 'inyecc'],
    'clinico_frases' => ['/\bme siento mal\b/'],

    // Sinónimos por servicio (clave = nombre normalizado, sin tildes ni mayúsculas)
    'sinonimos' => [
        'medicina general' => ['medico', 'doctor', 'doctora', 'medica'],
        'odontologia' => ['dentista', 'odontologo', 'odontologa', 'diente', 'dientes', 'muela', 'muelas', 'dental'],
    ],

    'menu' => ['Solicitar una cita', 'Consultar mi cita', 'Cancelar una cita', 'Reprogramar una cita', 'Información', 'Hablar con el personal'],

    'mensajes' => [
        'consentimiento' => 'Para registrar su cita necesito tratar sus datos personales (DNI, nombre y datos de la cita) solo para gestionar su atención, conforme a la Ley N.° 29733. ¿Acepta el tratamiento de sus datos?',
        'aviso_ia' => 'Algunos mensajes se procesan con un servicio de inteligencia artificial de Google, sin su DNI ni su nombre.',
        'consentimiento_rechazado' => 'Entendido. No se registró ningún dato. Si cambia de opinión puede volver a solicitar su cita, o acudir al módulo de admisión.',
        'saludo' => 'Hola, soy el asistente de citas del centro de salud. Puedo ayudarle a solicitar, consultar, cancelar o reprogramar una cita. ¿Qué desea hacer?',
        'despedida' => 'Con gusto. Hasta pronto.',
        'informacion' => 'Por ahora puedo ayudarle con sus citas. Para requisitos y horarios de atención, consulte en el módulo de admisión.',
        'humano' => 'Puede acudir al módulo de admisión y el personal le atenderá.',
        'clinico' => 'No puedo orientar sobre síntomas, diagnósticos ni tratamientos: solo gestiono citas. Si cree que es una emergencia, acuda de inmediato al establecimiento de salud más cercano. Puedo ayudarle a solicitar una cita o indicarle cómo comunicarse con el personal.',
        'aviso_clinico' => 'No puedo orientar sobre síntomas ni tratamientos; solo gestiono la cita.',
        'no_entiendo' => 'No logré entender su mensaje. Puede escribirlo de otra forma o elegir una opción.',
        'no_entiendo_2' => 'Sigo sin entender. Elija una opción o acuda al módulo de admisión para que el personal le atienda.',
        'sin_cupos' => 'No hay horarios disponibles por ahora. Puede acudir al módulo de admisión.',
    ],
];