<?php

/**
 * Organization Data DTO
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

declare(strict_types=1);

namespace BAmbitions\MxActs\DTO;

use Illuminate\Contracts\Support\Arrayable;

class OrganizationData implements Arrayable
{
    public function __construct(
        public readonly string $name,
        public readonly string $inn,
        public readonly ?string $kpp = null,
        public readonly ?string $address = null,
        public readonly ?string $okpo = null,
        public readonly ?string $phone = null,
        public readonly ?string $director = null,
        public readonly ?string $accountant = null,
        public readonly ?string $bankName = null,
        public readonly ?string $bankAccount = null,
        public readonly ?string $bik = null,
        public readonly ?string $corrAccount = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? '',
            inn: $data['inn'] ?? '',
            kpp: $data['kpp'] ?? null,
            address: $data['address'] ?? null,
            okpo: $data['okpo'] ?? null,
            phone: $data['phone'] ?? null,
            director: $data['director'] ?? null,
            accountant: $data['accountant'] ?? null,
            bankName: $data['bank_name'] ?? null,
            bankAccount: $data['bank_account'] ?? null,
            bik: $data['bik'] ?? null,
            corrAccount: $data['corr_account'] ?? null,
        );
    }

    public static function fromConfig(): self
    {
        return self::fromArray(config('mx-acts.default_keeper', []));
    }

    public function innKpp(): string
    {
        return $this->kpp ? "{$this->inn}/{$this->kpp}" : $this->inn;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'inn' => $this->inn,
            'kpp' => $this->kpp,
            'address' => $this->address,
            'okpo' => $this->okpo,
            'phone' => $this->phone,
            'director' => $this->director,
            'accountant' => $this->accountant,
            'bank_name' => $this->bankName,
            'bank_account' => $this->bankAccount,
            'bik' => $this->bik,
            'corr_account' => $this->corrAccount,
        ];
    }
}