<?php

$CRUD_CONFIG = [

    'peliculas' => [
        'tabla' => 'peliculas',
        'campos' => [
            'titulo' => [
                'label' => 'Título',
                'tipo' => 'text',
                'requerido' => true
            ],
            'sinopsis' => [
                'label' => 'Sinopsis',
                'tipo' => 'text'
            ],
            'duracion' => [
                'label' => 'Duración (min)',
                'tipo' => 'number'
            ],
            'fecha_lanzamiento' => [
                'label' => 'Fecha de estreno',
                'tipo' => 'date'
            ],'url_trailer' => [
                'label' => 'Trailer',
                'tipo' => 'text'
            ],
            'url_portada' => [
                'label' => 'Portada',
                'tipo' => 'file'
            ]
        ]
    ],

    'libros' => [
        'tabla' => 'libros',
        'campos' => [
            'titulo' => [
                'label' => 'Título',
                'tipo' => 'text',
                'requerido' => true
            ],
            'sinopsis' => [
                'label' => 'Sinopsis',
                'tipo' => 'text'
            ],
            'isbn' => [
                'label' => 'ISBN',
                'tipo' => 'number'
            ],
            'fecha_lanzamiento' => [
                'label' => 'Fecha de lanzamiento',
                'tipo' => 'date'
            ],
            'url_portada' => [
                'label' => 'Portada',
                'tipo' => 'file'
            ]
        ]
    ],

    'musica' => [
        'tabla' => 'canciones',
        'campos' => [
            'titulo' => [
                'label' => 'Título',
                'tipo' => 'text',
                'requerido' => true
            ],
            'audio' => [
                'label' => 'Audio',
                'tipo' => 'file'
            ],
            'url_portada' => [
                'label' => 'Portada',
                'tipo' => 'file'
            ],
            'fecha_lanzamiento' => [
                'label' => 'Fecha Lanzamiento',
                'tipo' => 'date'
            ]
            ,
            'letra_ruta' => [
                'label' => 'Letra',
                'tipo' => 'file'
            ]
        ]
    ],

    'series' => [
        'tabla' => 'series',
       'campos' => [
            'titulo' => [
                'label' => 'Título',
                'tipo' => 'text',
                'requerido' => true
            ],
            'sinopsis' => [
                'label' => 'Sinopsis',
                'tipo' => 'text'
            ],
            'numero_temporadas' => [
                'label' => 'Nº Temporadas',
                'tipo' => 'number'
            ],
            'duracion' => [
                'label' => 'Duración (min)',
                'tipo' => 'number'
            ],
            'fecha_lanzamiento' => [
                'label' => 'Fecha de estreno',
                'tipo' => 'date'
            ],'url_trailer' => [
                'label' => 'Trailer',
                'tipo' => 'text'
            ],
            'url_portada' => [
                'label' => 'Portada',
                'tipo' => 'file'
            ]
        ]
    ],

    'videojuegos' => [
        'tabla' => 'videojuegos',
       'campos' => [
            'titulo' => [
                'label' => 'Título',
                'tipo' => 'text',
                'requerido' => true
            ],
            'sinopsis' => [
                'label' => 'Sinopsis',
                'tipo' => 'text'
            ],
            'empresa_creadora' => [
                'label' => 'Empresa Creadora',
                'tipo' => 'text'
            ],
            'saga' => [
                'label' => 'Saga',
                'tipo' => 'text'
            ],
            'fecha_lanzamiento' => [
                'label' => 'Fecha de estreno',
                'tipo' => 'date'
            ],'url_trailer' => [
                'label' => 'Trailer',
                'tipo' => 'text'
            ],
            'url_portada' => [
                'label' => 'Portada',
                'tipo' => 'file'
            ]
        ]
    ]
];
