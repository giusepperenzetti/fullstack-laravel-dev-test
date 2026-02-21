<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms\Form;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('title')
                ->required()
                ->maxLength(255),

            TextInput::make('price')
                ->numeric()
                ->nullable(),

            TextInput::make('currency')
                ->default('EUR')
                ->maxLength(3),

            TextInput::make('category')
                ->nullable()
                ->maxLength(255),

            Textarea::make('description')
                ->rows(6)
                ->columnSpanFull(),

            Repeater::make('images')
                ->relationship()
                ->schema([
                    TextInput::make('url')
                        ->label('Image URL')
                        ->required()
                        ->maxLength(2048),

                    TextInput::make('alt')
                        ->nullable()
                        ->maxLength(255),

                    Hidden::make('sort_order')
                        ->default(0),
                ])
                ->orderable('sort_order')
                ->collapsed()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('preview')
                    ->label('Img')
                    ->getStateUsing(fn (Product $record) =>
                        $record->images()->orderBy('sort_order')->value('url')
                    )
                    ->square()
                    ->size(48),

                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('price')
                    ->sortable(),

                TextColumn::make('category')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}