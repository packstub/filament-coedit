<?php

namespace Packstub\CoEdit\Tests\Fixtures;

use Filament\Actions\Action;

/**
 * The Article resource keeps its edit page for the page tests, and with one Filament turns an EditAction
 * on its other pages into a link to it, which it refuses to mount as a modal (5.12.1 and 4.17.1 on).
 * A page with this trait stands in for a resource without an edit page, where the action opens the modal.
 */
trait EditsInAModal
{
    public function getDefaultActionUrl(Action $action): ?string
    {
        return null;
    }
}
