<?php

namespace Packstub\CoEdit\Tests\Fixtures;

use Filament\Actions\CreateAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\EditRecord;
use Packstub\CoEdit\Concerns\InteractsWithCoEdit;

class EditArticle extends EditRecord
{
    use InteractsWithCoEdit;

    protected static string $resource = ArticleResource::class;

    protected function getHeaderActions(): array
    {
        // Filament dispatches RecordSaved for a header CreateAction too, with this page as the page.
        // Category has no policy, and Filament asks the gate about another model's create (5.12.1 and 4.17.1 on).
        return [
            CreateAction::make('newCategory')
                ->model(Category::class)
                ->authorize(true)
                ->schema([TextInput::make('name')->required()]),
        ];
    }
}
