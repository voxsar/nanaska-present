<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PresentationAttemptResource\Pages;
use App\Filament\Resources\PresentationAttemptResource\RelationManagers;
use App\Models\PresentationAttempt;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PresentationAttemptResource extends Resource
{
    protected static ?string $model = PresentationAttempt::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
				Forms\Components\FileUpload::make('video_path')
					->label('Video Recording')
					->directory('videos')
					->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
					->maxSize(500000),
				Forms\Components\FileUpload::make('audio_path')
					->label('Audio Recording')
					->directory('audio')
					->acceptedFileTypes(['audio/mpeg', 'audio/wav', 'audio/ogg', 'audio/webm'])
					->maxSize(100000),
				Forms\Components\Textarea::make('transcript')->nullable(),
				Forms\Components\Textarea::make('visual_analysis')->nullable(),
				Forms\Components\Select::make('presentation_id')
					->relationship('presentation', 'title')
					->required(),
				Forms\Components\Select::make('user_id')
					->relationship('user', 'name')
					->required()
					->searchable()
					->preload(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
				Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
				Tables\Columns\TextColumn::make('presentation.title')->label('Presentation')->sortable()->searchable(),
				Tables\Columns\TextColumn::make('user.name')->label('User')->sortable()->searchable(),
				Tables\Columns\TextColumn::make('created_at')->label('Created At')->dateTime()->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPresentationAttempts::route('/'),
            'create' => Pages\CreatePresentationAttempt::route('/create'),
            'edit' => Pages\EditPresentationAttempt::route('/{record}/edit'),
        ];
    }
}
