<?php

declare(strict_types=1);

namespace Doctrine\Inflector\Rules\French;

use Doctrine\Inflector\Rules\Pattern;

final class Uninflected
{
    /** @return Pattern[] */
    public static function getSingular(): iterable
    {
        yield from self::getDefault();

        yield new Pattern('abcès');
        yield new Pattern('abus');
        yield new Pattern('accès');
        yield new Pattern('amas');
        yield new Pattern('ananas');
        yield new Pattern('anchois');
        yield new Pattern('anglais');
        yield new Pattern('autobus');
        yield new Pattern('avis');
        yield new Pattern('biais');
        yield new Pattern('bois');
        yield new Pattern('bourgeois');
        yield new Pattern('bras');
        yield new Pattern('brebis');
        yield new Pattern('bus');
        yield new Pattern('campus');
        yield new Pattern('cas');
        yield new Pattern('chaos');
        yield new Pattern('chas');
        yield new Pattern('chinois');
        yield new Pattern('colis');
        yield new Pattern('commis');
        yield new Pattern('compromis');
        yield new Pattern('concours');
        yield new Pattern('congrès');
        yield new Pattern('corps');
        yield new Pattern('cours');
        yield new Pattern('croquis');
        yield new Pattern('cyprès');
        yield new Pattern('débarras');
        yield new Pattern('débris');
        yield new Pattern('décès');
        yield new Pattern('devis');
        yield new Pattern('discours');
        yield new Pattern('dos');
        yield new Pattern('embarras');
        yield new Pattern('encens');
        yield new Pattern('engrais');
        yield new Pattern('époux');
        yield new Pattern('excès');
        yield new Pattern('fils');
        yield new Pattern('fois');
        yield new Pattern('français');
        yield new Pattern('gâchis');
        yield new Pattern('gars');
        yield new Pattern('glas');
        yield new Pattern('harnais');
        yield new Pattern('héros');
        yield new Pattern('intrus');
        yield new Pattern('iris');
        yield new Pattern('jus');
        yield new Pattern('kermès');
        yield new Pattern('legs');
        yield new Pattern('lilas');
        yield new Pattern('logis');
        yield new Pattern('maïs');
        yield new Pattern('maquis');
        yield new Pattern('marais');
        yield new Pattern('marquis');
        yield new Pattern('mars');
        yield new Pattern('mas');
        yield new Pattern('matelas');
        yield new Pattern('mépris');
        yield new Pattern('mets');
        yield new Pattern('mois');
        yield new Pattern('obus');
        yield new Pattern('os');
        yield new Pattern('ours');
        yield new Pattern('palais');
        yield new Pattern('paradis');
        yield new Pattern('parcours');
        yield new Pattern('pardessus');
        yield new Pattern('pays');
        yield new Pattern('permis');
        yield new Pattern('poids');
        yield new Pattern('pois');
        yield new Pattern('pouls');
        yield new Pattern('printemps');
        yield new Pattern('procès');
        yield new Pattern('processus');
        yield new Pattern('progrès');
        yield new Pattern('propos');
        yield new Pattern('prospectus');
        yield new Pattern('puits');
        yield new Pattern('rabais');
        yield new Pattern('radis');
        yield new Pattern('recours');
        yield new Pattern('refus');
        yield new Pattern('relais');
        yield new Pattern('remords');
        yield new Pattern('remous');
        yield new Pattern('repas');
        yield new Pattern('repos');
        yield new Pattern('rhinocéros');
        yield new Pattern('rictus');
        yield new Pattern('rubis');
        yield new Pattern('sas');
        yield new Pattern('secours');
        yield new Pattern('sens');
        yield new Pattern('souris');
        yield new Pattern('stress');
        yield new Pattern('succès');
        yield new Pattern('surplus');
        yield new Pattern('sursis');
        yield new Pattern('talus');
        yield new Pattern('tapis');
        yield new Pattern('tas');
        yield new Pattern('taudis');
        yield new Pattern('temps');
        yield new Pattern('tennis');
        yield new Pattern('terminus');
        yield new Pattern('tiers');
        yield new Pattern('tournevis');
        yield new Pattern('univers');
        yield new Pattern('velours');
        yield new Pattern('verglas');
        yield new Pattern('vernis');
        yield new Pattern('virus');
        yield new Pattern('vis');
    }

    /** @return Pattern[] */
    public static function getPlural(): iterable
    {
        yield from self::getDefault();
    }

    /** @return Pattern[] */
    private static function getDefault(): iterable
    {
        yield new Pattern('');
    }
}
