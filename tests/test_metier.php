<?php
declare(strict_types=1);

test('Autoriser une transition de en_attente vers confirme', function (): void {
    expectSame(true, DemandeService::transitionAutorisee('en_attente', 'confirme'));
});

test('Refuser une transition de confirme vers en_attente', function(): void {
    expectSame(false, DemandeService::transitionAutorisee('confirme', 'en_attente'));
});

test('Autoriser une transition de confirme vers annule', function (): void {
    expectSame(true, DemandeService::transitionAutorisee('confirme', 'annule'));
});

test('Refuser une transition depuis une demande annulée', function (): void {
    expectSame(false, DemandeService::transitionAutorisee('annule', 'confirme'));
});