<?php

namespace Packstub\CoEdit\Tests\Fixtures;

use Filament\Resources\Pages\ListRecords;

class ListArticles extends ListRecords
{
    use EditsInAModal;

    protected static string $resource = ArticleResource::class;
}
