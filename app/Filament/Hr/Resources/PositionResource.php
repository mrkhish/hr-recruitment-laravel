<?php

namespace App\Filament\Hr\Resources;

use App\Filament\Hr\Resources\PositionResource\Pages;
use App\Models\Position;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PositionResource extends Resource
{
    protected static ?string $model = Position::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationLabel = 'پست‌های شغلی';

    protected static ?string $modelLabel = 'پست شغلی';

    protected static ?string $pluralModelLabel = 'پست‌های شغلی';

    protected static ?string $slug = 'positions';

    protected static ?int $navigationSort = -1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->label('عنوان پست')
                ->placeholder('مثلاً: مدیر فروش')
                ->required()
                ->maxLength(100)
                ->columnSpanFull(),

            Forms\Components\Select::make('category')
                ->label('این پست مخصوص کدام بخش است؟')
                ->options(['manager' => 'مدیران', 'expert' => 'کارشناسان'])
                ->required()
                ->helperText('پست فقط در همان بخش به متقاضی نمایش داده می‌شود.'),

            Forms\Components\Toggle::make('is_open')
                ->label('ثبت‌نام برای این پست باز باشد؟')
                ->default(true)
                ->onColor('success')
                ->offColor('danger'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('عنوان پست')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('category')
                    ->label('بخش')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) { 'manager' => 'مدیران', 'expert' => 'کارشناسان', default => 'هر دو (تعیین نشده)' })
                    ->color(fn ($state) => match ($state) { 'manager' => 'warning', 'expert' => 'info', default => 'gray' }),

                Tables\Columns\IconColumn::make('is_open')
                    ->label('وضعیت')
                    ->boolean()
                    ->trueIcon('heroicon-o-lock-open')
                    ->falseIcon('heroicon-o-lock-closed')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('job_applications_count')
                    ->label('تعداد متقاضی')
                    ->counts('jobApplications')
                    ->badge(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('بخش')
                    ->options(['manager' => 'مدیران', 'expert' => 'کارشناسان']),
            ])
            ->actions([
                Tables\Actions\Action::make('toggle_open')
                    ->label(fn (Position $record) => $record->is_open ? 'بستن ثبت‌نام' : 'باز کردن ثبت‌نام')
                    ->icon(fn (Position $record) => $record->is_open ? 'heroicon-o-lock-closed' : 'heroicon-o-lock-open')
                    ->color(fn (Position $record) => $record->is_open ? 'danger' : 'success')
                    ->action(fn (Position $record) => $record->update(['is_open' => !$record->is_open])),

                Tables\Actions\EditAction::make()->label('ویرایش'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPositions::route('/'),
            'create' => Pages\CreatePosition::route('/create'),
            'edit' => Pages\EditPosition::route('/{record}/edit'),
        ];
    }
}
