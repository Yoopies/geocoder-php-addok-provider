<?php

declare(strict_types=1);

/*
 * This file is part of the Geocoder package.
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @license    MIT License
 */

namespace Geocoder\Provider\Addok\Model;

use Geocoder\Model\Address;

/**
 * Address enriched with French specific data (INSEE city code, former city).
 *
 * The parent constructor is final since willdurand/geocoder v5, so the extra
 * properties are set after construction instead of through the constructor.
 */
class FrenchAddress extends Address
{
    private ?string $cityCode = null;
    private ?string $oldCityCode = null;
    private ?string $oldCity = null;

    public function getCityCode(): ?string
    {
        return $this->cityCode;
    }

    public function getOldCityCode(): ?string
    {
        return $this->oldCityCode;
    }

    public function getOldCity(): ?string
    {
        return $this->oldCity;
    }

    public function setCityCode(?string $cityCode): self
    {
        $this->cityCode = $cityCode;

        return $this;
    }

    public function setOldCityCode(?string $oldCityCode): self
    {
        $this->oldCityCode = $oldCityCode;

        return $this;
    }

    public function setOldCity(?string $oldCity): self
    {
        $this->oldCity = $oldCity;

        return $this;
    }

    /**
     * Create a FrenchAddress with an array.
     *
     * Accepts the same keys as Address::createFromArray(), plus "cityCode",
     * "oldCityCode" and "oldCity". When no country is given, it is deduced
     * from the postal code (overseas territories, France otherwise).
     *
     * @param array<string, mixed> $data
     */
    public static function createFromArray(array $data): static
    {
        if (empty($data['country']) && empty($data['countryCode'])) {
            [$data['country'], $data['countryCode']] = self::guessCountry($data['postalCode'] ?? null);
        }

        $address = parent::createFromArray($data);
        $address->cityCode = $data['cityCode'] ?? null;
        $address->oldCityCode = $data['oldCityCode'] ?? null;
        $address->oldCity = $data['oldCity'] ?? null;

        return $address;
    }

    /**
     * @return array{0: string|null, 1: string|null} country name and ISO code
     */
    private static function guessCountry(?string $postalCode): array
    {
        if (null === $postalCode) {
            return [null, null];
        }

        return match (substr($postalCode, 0, 3)) {
            '971' => ['Guadeloupe', 'GP'],
            '972' => ['Martinique', 'MQ'],
            '973' => ['Guyane', 'GF'],
            '974' => ['La Réunion', 'RE'],
            '975' => ['Saint-Pierre-et-Miquelon', 'PM'],
            '976' => ['Mayotte', 'YT'],
            '977' => ['Saint-Barthélemy', 'BL'],
            '978' => ['Saint-Martin', 'MF'],
            '986' => ['Wallis-et-Futuna', 'WF'],
            '987' => ['Polynésie française', 'PF'],
            '988' => ['Nouvelle-Calédonie', 'NC'],
            default => ['France', 'FR'],
        };
    }
}
