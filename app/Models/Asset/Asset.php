<?php

namespace App\Models\Asset;

use App\Enums\Asset\AssetCategory;
use App\Casts\AssetUnitCast;
use App\Models\AssetDepreciation;
use App\Models\FinanceAssetPolicy;
use App\Models\Log\MaintenanceLog;
use App\Support\AssetPublicUrl;
use App\Services\Asset\AssetFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * Core inventory master model.
 *
 * This model currently represents the operational identity of an asset.
 * Finance depreciation policy data is expected to live in dedicated finance
 * tables when the automated depreciation flow is completed.
 */
class Asset extends Model
{
    use HasFactory, HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected $casts = [
        'category' => AssetCategory::class,
        'unit' => AssetUnitCast::class,
        'last_imported_at' => 'datetime',
        'purchase_price' => 'decimal:2',
    ];

    protected function serialNumber(): Attribute
    {
        return Attribute::make(
            set: fn($value) => $value ? trim((string) $value) : null
        );
    }

    protected function location(): Attribute
    {
        return Attribute::make(
            set: fn($value) => $value ? trim((string) $value) : null
        );
    }

    public static function validateRegistrationPayload(array $data, ?string $ignoreAssetId = null)
    {
        $validator = Validator::make($data, 
            [
                'category' => ['required', Rule::enum(AssetCategory::class)], 
                'unit' => ['required', Rule::exists('asset_units', 'name')],
                'account_code' => [
                    'required',
                    'string',
                    Rule::unique('assets', 'account_code')->ignore($ignoreAssetId),
                ],
                'location' => ['required', 'string'],
                'serial_number' => [
                    'nullable',
                    'string',
                    Rule::unique('assets', 'serial_number')->ignore($ignoreAssetId),
                ],
                'purchase_year'=> ['nullable', 'string'],
                'purchase_price' => ['nullable', 'numeric', 'min:0'],
            ],
            [
                'category.required' => 'Kategori aset wajib diisi.',
                'category.*' => 'Kategori aset tidak valid.',

                'account_code.required' => 'Kode aset wajib diisi.',
                'account_code.string' => 'Kode aset tidak valid.',
                'account_code.unique' => 'Kode aset sudah terdaftar.',

                'unit.required' => 'Unit wajib diisi.',
                'unit.*' => 'Unit tidak valid.',

                'location.required' => 'Lokasi wajib diisi.',
                'location.string' => 'Lokasi tidak valid.',

                'serial_number.*' => 'Nomor seri tidak valid.',
                'serial_number.unique' => 'Nomor seri sudah terdaftar.',

                'purchase_year.string' => 'Input tahun pembelian harus berupa teks.',
                'purchase_price.numeric' => 'Harga aset harus berupa angka.',
                'purchase_price.min' => 'Harga aset tidak boleh kurang dari 0.',
            ]
        );

        if($validator->fails())
            throw new \Exception($validator->errors()->first(), 422);

        return $validator->validated();
    }

    public function airConditionerDetail()
    {
        return $this->hasOne(AirConditionerDetail::class);
    }

    public function computerComponents()
    {
        return $this->hasMany(ComputerComponent::class);
    }

    public function vehicleDetail()
    {
        return $this->hasOne(VehicleDetail::class);
    }

    public function electronicDetail()
    {
        return $this->hasOne(ElectronicDetail::class);
    }

    public function roomInventoryDetail()
    {
        return $this->hasOne(RoomInventoryDetail::class);
    }

    public function buildingInfrastructureDetail()
    {
        return $this->hasOne(BuildingInfrastructureDetail::class);
    }

    public function loadWithRelation()
    {
        $handler = AssetFactory::createHandler($this->category);
        $relationName = $handler->getRelationName();
        $relations = ['maintenanceLogs.maintenanceDocumentations'];

        if ($relationName !== '') {
            array_unshift($relations, $relationName);
        }

        return $this->load($relations);
    }

    public function generateQRCode()
    {
        $assetId = $this->id;
        $uniqueId = Str::uuid()->toString();
        $qr = QrCode::size(512)
            ->format('svg')
            ->generate(AssetPublicUrl::detailUrl($assetId));

        $filePath = "asset_qr_codes/{$assetId}-{$uniqueId}.svg";
        Storage::disk('public')->put($filePath, $qr);

        return $filePath;
    }

    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class, 'asset_id');
    }

    public function assetDepreciations(): HasMany
    {
        // Stores posted depreciation history snapshots, not the editable policy
        // definition itself.
        return $this->hasMany(AssetDepreciation::class, 'asset_id');
    }

    public function financePolicies(): HasMany
    {
        return $this->hasMany(FinanceAssetPolicy::class, 'asset_id');
    }
}
