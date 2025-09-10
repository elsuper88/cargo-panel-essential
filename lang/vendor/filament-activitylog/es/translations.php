<?php

return [
    'data' => [
        'timeline-configuration-data' => [
            'empty-state-heading' => 'Aún no hay actividades',
            'empty-state-description' => 'Este :modelLabel actualmente no ha registrado ninguna actividad aún.',
        ],
    ],
    'components' => [
        'timeline' => [
            'search' => [
                'placeholder' => 'Escribe para buscar',
            ],
        ],
    ],
    'actions' => [
        'timeline-action' => [
            'label' => 'Actividades',
            'modal_cancel_action_label' => 'Cerrar',
        ],
    ],
    'activity-timeline-item' => [
        'event-descriptions' => [
            'created' => [
                'causer' => '**:causerName** creó el :modelLabel.',
                'causer-relationship' => '**:causerName** agregó un :relationshipName relacionado.',
                'causer-relationship-related-record-title' => '**:causerName** agregó el :relationshipName relacionado **:relatedRecordTitle**.',
                'without-causer' => 'El :modelLabel fue creado.',
                'without-causer-relationship' => 'Un :relationshipName relacionado fue creado.',
                'without-causer-relationship-related-record-title' => 'Un :relationshipName relacionado **:relatedRecordTitle** fue creado.',
            ],
            'updated' => [
                'causer-changes-summary' => '**:causerName** actualizó :changesSummary.',
                'causer-changes-summary-relationship' => '**:causerName** actualizó el :relationshipName relacionado :changesSummary.',
                'causer-changes-summary-relationship-related-record-title' => '**:causerName** actualizó el :relationshipName relacionado **:relatedRecordTitle** :changesSummary.',
                'causer-without-changes-summary' => '**:causerName** actualizó el :modelLabel.',
                'causer-without-changes-summary-relationship' => '**:causerName** actualizó el :relationshipName relacionado.',
                'causer-without-changes-summary-relationship-related-record-title' => '**:causerName** actualizó el :relationshipName relacionado **:relatedRecordTitle**.',
                'without-causer-changes-summary' => 'El :modelLabel fue actualizado estableciendo :changesSummary.',
                'without-causer-changes-summary-relationship' => 'Un :relationshipName relacionado fue actualizado estableciendo :changesSummary.',
                'without-causer-changes-summary-relationship-related-record-title' => 'El :relationshipName relacionado **:relatedRecordTitle** fue actualizado estableciendo :changesSummary.',
                'without-causer-without-changes-summary' => 'El :modelLabel fue actualizado.',
                'without-causer-without-changes-summary-relationship' => 'Un :relationshipName relacionado fue actualizado.',
                'without-causer-without-changes-summary-relationship-related-record-title' => 'El :relationshipName relacionado **:relatedRecordTitle** fue actualizado.',
            ],
            'deleted' => [
                'causer' => '**:causerName** eliminó el :modelLabel.',
                'causer-relationship' => '**:causerName** eliminó un :relationshipName relacionado.',
                'causer-relationship-related-record-title' => '**:causerName** eliminó el :relationshipName relacionado **:relatedRecordTitle**.',
                'without-causer' => 'El :modelLabel fue eliminado.',
                'without-causer-relationship' => 'Un :relationshipName relacionado fue eliminado.',
                'without-causer-relationship-related-record-title' => 'El :relationshipName relacionado **:relatedRecordTitle** fue eliminado.',
            ],
            'restored' => [
                'causer' => '**:causerName** restauró el :modelLabel.',
                'causer-relationship' => '**:causerName** restauró un :relationshipName relacionado.',
                'causer-relationship-related-record-title' => '**:causerName** restauró el :relationshipName relacionado **:relatedRecordTitle**.',
                'without-causer' => 'El :modelLabel fue restaurado.',
                'without-causer-relationship' => 'Un :relationshipName relacionado fue restaurado.',
                'without-causer-relationship-related-record-title' => 'El :relationshipName relacionado **:relatedRecordTitle** fue restaurado.',
            ],
            'custom' => [
                'causer' => '**:causerName** :event el :modelLabel.',
                'causer-relationship' => '**:causerName** :event un :relationshipName relacionado.',
                'causer-relationship-related-record-title' => '**:causerName** :event el :relationshipName relacionado **:relatedRecordTitle**.',
                'without-causer' => 'El :modelLabel fue :event.',
                'without-causer-relationship' => 'Un :relationshipName relacionado fue :event.',
                'without-causer-relationship-related-record-title' => 'El :relationshipName relacionado **:relatedRecordTitle** fue :event.',
            ],
            'no-subject' => [
                'causer' => '**:causerName** :event.',
                'causer-relationship' => '**:causerName** :event el :relationshipName relacionado.',
                'causer-relationship-related-record-title' => '**:causerName** :event el :relationshipName relacionado **:relatedRecordTitle**.',
                'without-causer' => ':event.',
                'without-causer-relationship' => 'El :relationshipName relacionado :event.',
                'without-causer-relationship-related-record-title' => 'El :relationshipName relacionado **:relatedRecordTitle** :event.',
            ],
            'changesSummary' => [
                'attribute' => '**:attributeLabel** a **:newAttributeValue**',
                'attributeWithOld' => '**:attributeLabel** de :oldAttributeValue a **:newAttributeValue**',
                'attributeFromBlankWithOld' => '**:attributeLabel** de un campo vacío a **:newAttributeValue**',
                'attributeFromBlankToBlankWithOld' => '**:attributeLabel** de un campo vacío a un campo vacío',
                'attributeToBlank' => '**:attributeLabel** a un campo vacío',
                'attributeToBlankWithOld' => '**:attributeLabel** de :oldAttributeValue a un campo vacío',
                'finalGlue' => ' y ',
                'values' => [
                    'boolean-1' => 'verdadero',
                    'boolean-0' => 'falso',
                ],
            ],
        ],
        'actions' => [
            'view_batch' => [
                'label' => 'Historial relacionado',
                'modal_heading' => 'Ver historial relacionado',
                'modal_description' => 'Este evento es parte de un lote de eventos. A continuación puedes ver qué otros eventos han sido parte de este lote, incluyendo el evento que seleccionaste.',
            ],
        ],
    ],
];
