<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Customer')
                ->schema([
                    TextInput::make('customer_name')
                        ->label('Nama Customer')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('customer_email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->maxLength(255),

                    TextInput::make('customer_phone')
                        ->label('No. Telepon')
                        ->tel()
                        ->required()
                        ->maxLength(20),

                    Textarea::make('shipping_address')
                        ->label('Alamat Pengiriman')
                        ->required()
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Status & Total')
                ->schema([
                    Select::make('status')
                        ->options(Order::STATUSES)
                        ->required()
                        ->native(false)
                        ->default('pending'),

                    TextInput::make('total_amount')
                        ->label('Total')
                        ->numeric()
                        ->prefix('Rp')
                        ->required()
                        ->disabled()
                        ->dehydrated(),
                ])
                ->columns(2),

            Section::make('Order Items')
                ->schema([
                    Repeater::make('items')
                        ->relationship('items')
                        ->live()
                        ->schema([
                            Select::make('product_id')
                                ->label('Produk')
                                ->options(Product::query()->pluck('name', 'id'))
                                ->searchable()
                                ->required()
                                ->live()
                                ->dehydrated(false) // tidak disimpan ke order_items, cuma bantu filter ukuran
                                ->afterStateHydrated(function ($component, $state, $record) {
                                    if ($record && $record->productVariant) {
                                        $component->state($record->productVariant->product_id);
                                    }
                                }),

                            Select::make('product_variant_id')
                                ->label('Ukuran')
                                ->options(function (Get $get) {
                                    $productId = $get('product_id');
                                    if (! $productId) {
                                        return [];
                                    }
                                    return ProductVariant::where('product_id', $productId)
                                        ->get()
                                        ->mapWithKeys(fn ($v) => [$v->id => "{$v->size} (Stok: {$v->stock})"]);
                                })
                                ->required()
                                ->live()
                                ->afterStateUpdated(function ($state, callable $set) {
                                    $variant = ProductVariant::find($state);
                                    if ($variant) {
                                        $set('price', $variant->product->price);
                                    }
                                }),

                            TextInput::make('quantity')
                                ->numeric()
                                ->required()
                                ->minValue(1)
                                ->default(1)
                                ->live(onBlur: true),

                            TextInput::make('price')
                                ->label('Harga Satuan')
                                ->numeric()
                                ->prefix('Rp')
                                ->required()
                                ->live(onBlur: true),
                        ])
                        ->columns(4)
                        ->minItems(1)
                        ->required()
                        ->columnSpanFull()
                        ->afterStateUpdated(function (Get $get, Set $set) {
                            self::updateTotal($get, $set);
                        }),
                ]),
        ]);
    }

    protected static function updateTotal(Get $get, Set $set): void
    {
        $items = $get('items') ?? [];

        $total = collect($items)->sum(function ($item) {
            $quantity = (float) ($item['quantity'] ?? 0);
            $price = (float) ($item['price'] ?? 0);
            return $quantity * $price;
        });

        $set('total_amount', $total);
    }
}