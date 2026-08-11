<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class Profile extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user';

    protected static string|\UnitEnum|null $navigationGroup = 'User & Access Management';

    protected string $view = 'filament.pages.profile';

    protected static bool $shouldRegisterNavigation = true;

    public $first_name;

    public $last_name;

    public $email;

    public array $credentials = [];

    public function mount(): void
    {
        $user = auth()->user();

        $this->first_name = $user->first_name;
        $this->last_name = $user->last_name;
        $this->email = $user->email;
        $this->credentials = $user->credentials
            ->map(fn ($credential): array => [
                'id' => $credential->id,
                'name' => $credential->name,
                'auth_type' => $credential->auth_type,
                ...($credential->config ?? []),
            ])
            ->values()
            ->all();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Profile')
                ->tabs([
                    Tab::make('Personal Information')
                        ->schema([
                            Section::make()
                                ->schema([
                                    TextInput::make('first_name')
                                        ->label('First Name')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('last_name')
                                        ->label('Last Name')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('email')
                                        ->label('Email')
                                        ->email()
                                        ->required()
                                        ->maxLength(255)
                                        ->rules(fn (): array => [Rule::unique('users', 'email')->ignore(auth()->id())]),
                                ]),
                        ]),

                    Tab::make('Credentials')
                        ->schema([
                            Repeater::make('credentials')
                                ->label('Credentials')
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Credential Name')
                                        ->required(),
                                    Select::make('auth_type')
                                        ->label('Authentication Type')
                                        ->options([
                                            'no_auth' => 'No Auth',
                                            'basic_auth' => 'Basic Auth',
                                            'bearer_token' => 'Bearer Token',
                                            'jwt_bearer' => 'JWT Bearer',
                                            'digest_auth' => 'Digest Auth',
                                            'oauth1' => 'OAuth 1.0',
                                            'hawk' => 'Hawk Authentication',
                                            'aws' => 'AWS Signature',
                                            'ntlm' => 'NTLM Authentication',
                                            'api_key' => 'API Key',
                                            'akamai' => 'Akamai EdgeGrid',
                                            'asap' => 'ASAP (Atlassian)',
                                        ])
                                        ->reactive()
                                        ->default('no_auth')
                                        ->required(),

                                    Section::make('Configuration')
                                        ->schema(function (Get $get) {
                                            $authType = $get('auth_type');

                                            return match ($authType) {
                                                'no_auth' => [],

                                                'basic_auth' => [
                                                    TextInput::make('username')
                                                        ->label('Username')
                                                        ->required(),
                                                    TextInput::make('password')
                                                        ->label('Password')
                                                        ->password()
                                                        ->revealable()
                                                        ->required(),
                                                ],

                                                'bearer_token' => [
                                                    Textarea::make('token')
                                                        ->label('Token')
                                                        ->required()
                                                        ->rows(3),
                                                ],

                                                'jwt_bearer' => [
                                                    Select::make('algorithm')
                                                        ->label('Algorithm')
                                                        ->options([
                                                            'HS256' => 'HS256',
                                                            'HS384' => 'HS384',
                                                            'HS512' => 'HS512',
                                                            'RS256' => 'RS256',
                                                            'RS384' => 'RS384',
                                                            'RS512' => 'RS512',
                                                            'PS256' => 'PS256',
                                                            'PS384' => 'PS384',
                                                            'PS512' => 'PS512',
                                                            'ES256' => 'ES256',
                                                            'ES512' => 'ES512',
                                                        ])
                                                        ->required(),
                                                    TextInput::make('secret')
                                                        ->label('Secret')
                                                        ->password()
                                                        ->revealable()
                                                        ->required(),
                                                    Checkbox::make('secret_base64_encoded')
                                                        ->label('Secret Base64 Encoded'),
                                                    Textarea::make('payload')
                                                        ->label('Payload (JSON)')
                                                        ->required()
                                                        ->rows(3),
                                                    TextInput::make('header_prefix')
                                                        ->label('Header Prefix'),
                                                    Textarea::make('jwt_headers')
                                                        ->label('JWT Headers (JSON)')
                                                        ->rows(3),
                                                ],

                                                'digest_auth' => [
                                                    TextInput::make('username')
                                                        ->label('Username')
                                                        ->required(),
                                                    TextInput::make('password')
                                                        ->label('Password')
                                                        ->password()
                                                        ->revealable()
                                                        ->required(),
                                                    TextInput::make('realm')
                                                        ->label('Realm'),
                                                    TextInput::make('nonce')
                                                        ->label('Nonce'),
                                                    Select::make('algorithm')
                                                        ->label('Algorithm')
                                                        ->options([
                                                            'MD5' => 'MD5',
                                                            'MD5-sess' => 'MD5-sess',
                                                            'SHA-256' => 'SHA-256',
                                                            'SHA-256-sess' => 'SHA-256-sess',
                                                            'SHA-512-256' => 'SHA-512-256',
                                                            'SHA-512-256-sess' => 'SHA-512-256-sess',
                                                        ]),
                                                    TextInput::make('qop')
                                                        ->label('QOP'),
                                                    TextInput::make('nonce_count')
                                                        ->label('Nonce Count')
                                                        ->numeric(),
                                                    TextInput::make('client_nonce')
                                                        ->label('Client Nonce'),
                                                    TextInput::make('opaque')
                                                        ->label('Opaque'),
                                                ],

                                                'oauth1' => [
                                                    Select::make('signature_method')
                                                        ->label('Signature Method')
                                                        ->options([
                                                            'HMAC-SHA1' => 'HMAC-SHA1',
                                                            'HMAC-SHA256' => 'HMAC-SHA256',
                                                            'HMAC-SHA512' => 'HMAC-SHA512',
                                                            'RSA-SHA1' => 'RSA-SHA1',
                                                            'RSA-SHA256' => 'RSA-SHA256',
                                                            'RSA-SHA512' => 'RSA-SHA512',
                                                            'PLAINTEXT' => 'PLAINTEXT',
                                                        ])
                                                        ->required(),
                                                    TextInput::make('consumer_key')
                                                        ->label('Consumer Key')
                                                        ->required(),
                                                    TextInput::make('consumer_secret')
                                                        ->label('Consumer Secret')
                                                        ->password()
                                                        ->revealable()
                                                        ->required(),
                                                    TextInput::make('access_token')
                                                        ->label('Access Token')
                                                        ->password()
                                                        ->revealable(),
                                                    TextInput::make('token_secret')
                                                        ->label('Token Secret')
                                                        ->password()
                                                        ->revealable(),
                                                    TextInput::make('callback_url')
                                                        ->label('Callback URL')
                                                        ->url(),
                                                    TextInput::make('verifier')
                                                        ->label('Verifier'),
                                                    TextInput::make('timestamp')
                                                        ->label('Timestamp'),
                                                    TextInput::make('nonce')
                                                        ->label('Nonce'),
                                                    TextInput::make('version')
                                                        ->label('Version'),
                                                    TextInput::make('realm')
                                                        ->label('Realm'),
                                                    Checkbox::make('include_body_hash')
                                                        ->label('Include Body Hash'),
                                                ],

                                                'hawk' => [
                                                    TextInput::make('hawk_auth_id')
                                                        ->label('Hawk Auth ID')
                                                        ->required(),
                                                    TextInput::make('hawk_auth_key')
                                                        ->label('Hawk Auth Key')
                                                        ->password()
                                                        ->revealable()
                                                        ->required(),
                                                    Select::make('algorithm')
                                                        ->label('Algorithm')
                                                        ->options([
                                                            'SHA-1' => 'SHA-1',
                                                            'SHA-256' => 'SHA-256',
                                                        ])
                                                        ->required(),
                                                    TextInput::make('user')
                                                        ->label('User'),
                                                    TextInput::make('nonce')
                                                        ->label('Nonce'),
                                                    TextInput::make('ext')
                                                        ->label('Ext'),
                                                    TextInput::make('app')
                                                        ->label('App'),
                                                    TextInput::make('dlg')
                                                        ->label('Dlg'),
                                                    TextInput::make('timestamp')
                                                        ->label('Timestamp'),
                                                    Checkbox::make('include_payload_hash')
                                                        ->label('Include Payload Hash'),
                                                ],

                                                'aws' => [
                                                    TextInput::make('access_key')
                                                        ->label('Access Key')
                                                        ->password()
                                                        ->revealable()
                                                        ->required(),
                                                    TextInput::make('secret_key')
                                                        ->label('Secret Key')
                                                        ->password()
                                                        ->revealable()
                                                        ->required(),
                                                    TextInput::make('region')
                                                        ->label('AWS Region')
                                                        ->required(),
                                                    TextInput::make('service_name')
                                                        ->label('Service Name')
                                                        ->required(),
                                                    TextInput::make('session_token')
                                                        ->label('Session Token')
                                                        ->password()
                                                        ->revealable(),
                                                ],

                                                'ntlm' => [
                                                    TextInput::make('username')
                                                        ->label('Username')
                                                        ->required(),
                                                    TextInput::make('password')
                                                        ->label('Password')
                                                        ->password()
                                                        ->revealable()
                                                        ->required(),
                                                    TextInput::make('domain')
                                                        ->label('Domain'),
                                                    TextInput::make('workstation')
                                                        ->label('Workstation'),
                                                ],

                                                'api_key' => [
                                                    TextInput::make('key')
                                                        ->label('Key')
                                                        ->required(),
                                                    TextInput::make('value')
                                                        ->label('Value')
                                                        ->password()
                                                        ->revealable()
                                                        ->required(),
                                                    Select::make('add_to')
                                                        ->label('Add To')
                                                        ->options([
                                                            'header' => 'Header',
                                                            'query' => 'Query Params',
                                                        ])
                                                        ->required(),
                                                ],

                                                'akamai' => [
                                                    TextInput::make('access_token')
                                                        ->label('Access Token')
                                                        ->password()
                                                        ->revealable()
                                                        ->required(),
                                                    TextInput::make('client_token')
                                                        ->label('Client Token')
                                                        ->password()
                                                        ->revealable()
                                                        ->required(),
                                                    TextInput::make('client_secret')
                                                        ->label('Client Secret')
                                                        ->password()
                                                        ->revealable()
                                                        ->required(),
                                                    TextInput::make('nonce')
                                                        ->label('Nonce'),
                                                    TextInput::make('timestamp')
                                                        ->label('Timestamp'),
                                                    TextInput::make('base_url')
                                                        ->label('Base URL')
                                                        ->required()
                                                        ->url(),
                                                    TextInput::make('max_body_size')
                                                        ->label('Max Body Size')
                                                        ->numeric(),
                                                ],

                                                'asap' => [
                                                    TextInput::make('algorithm')
                                                        ->label('Algorithm')
                                                        ->required(),
                                                    TextInput::make('issuer')
                                                        ->label('Issuer')
                                                        ->required(),
                                                    TextInput::make('audience')
                                                        ->label('Audience')
                                                        ->required(),
                                                    TextInput::make('key_id')
                                                        ->label('Key ID')
                                                        ->required(),
                                                    Textarea::make('private_key')
                                                        ->label('Private Key')
                                                        ->required()
                                                        ->rows(3),
                                                    TextInput::make('subject')
                                                        ->label('Subject'),
                                                    Textarea::make('additional_claims')
                                                        ->label('Additional Claims (JSON)')
                                                        ->rows(3),
                                                    TextInput::make('expiry')
                                                        ->label('Expiry'),
                                                ],

                                                default => [],
                                            };
                                        })
                                        ->visible(fn (Get $get) => filled($get('auth_type')) && $get('auth_type') !== 'no_auth')
                                        ->columns(2),
                                ])
                                ->columnSpanFull(),
                        ]),
                ])
                ->columnSpanFull(),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        /** @var User $user */
        $user = auth()->user();
        $credentials = array_values($data['credentials'] ?? []);

        DB::transaction(function () use ($user, $data, $credentials): void {
            $user->update([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
            ]);

            $retainedIds = collect($credentials)->pluck('id')->filter()->map(fn ($id): int => (int) $id);
            $deletionQuery = $user->credentials();

            if ($retainedIds->isNotEmpty()) {
                $deletionQuery->whereNotIn('id', $retainedIds);
            }

            $deletionQuery->delete();

            foreach ($credentials as $credential) {
                $attributes = [
                    'name' => $credential['name'],
                    'auth_type' => $credential['auth_type'],
                    'config' => Arr::except($credential, ['id', 'name', 'auth_type']),
                ];

                if (filled($credential['id'] ?? null)) {
                    $user->credentials()->whereKey($credential['id'])->firstOrFail()->update($attributes);
                } else {
                    $user->credentials()->create($attributes);
                }
            }
        });

        $this->mount();

        Notification::make()
            ->success()
            ->title('Profile updated successfully')
            ->send();
    }
}
