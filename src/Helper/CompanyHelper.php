<?php

namespace App\Helper;

use App\Entity\CObject;
use App\Entity\Company;
use App\Exception\BadBalance;
use Money\Money;

class CompanyHelper
{
    public static function generateMoneyObjectFromPrice($price, Company $company)
    {
        $price = doubleval($price);
        $price *= 100; //умножаем на 100 для MoneyPhp
        $price = intval(round($price));
        $currency = strtoupper($company->getCurrency() ?? 'rub');
        if (mb_strlen(trim($currency)) <= 0) {
            $currency = 'RUB';
        }
        return Money::$currency($price);
    }

    public static function formatMoney(Money $money)
    {
        return $money->getCurrency()->getCode() . ' ' . round(floatval($money->getAmount()) / 100, 2);
    }

    public static function getCacheKey($name, Company $company): string
    {
        return $name . '.' . $company->getId();
    }

    public static function getCurrencyByCountry($country)
    {
        $countries = array (
            'AU' => 'AUD',
            'AT' => 'EUR',
            'AZ' => 'AZN',
            'AX' => 'EUR',
            'AL' => 'ALL',
            'DZ' => 'DZD',
            'VI' => 'USD',
            'AS' => 'USD',
            'AI' => 'XCD',
            'AO' => 'AOA',
            'AD' => 'EUR',
            'AQ' => 'USD',
            'AG' => 'XCD',
            'AR' => 'ARS',
            'AM' => 'AMD',
            'AW' => 'AWG',
            'AF' => 'AFN',
            'BS' => 'BSD',
            'BD' => 'BDT',
            'BB' => 'BBD',
            'BH' => 'BHD',
            'BZ' => 'BZD',
            'BY' => 'BYN',
            'BE' => 'EUR',
            'BJ' => 'XOF',
            'BM' => 'BMD',
            'BG' => 'BGN',
            'BO' => 'BOB',
            'BQ' => 'USD',
            'BA' => 'BAM',
            'BW' => 'BWP',
            'BR' => 'BRL',
            'IO' => 'USD',
            'VG' => 'USD',
            'BN' => 'BND',
            'BF' => 'XOF',
            'BI' => 'BIF',
            'BT' => 'BTN',
            'VU' => 'VUV',
            'VA' => 'EUR',
            'GB' => 'GBP',
            'HU' => 'HUF',
            'VE' => 'VES',
            'UM' => 'USD',
            'TL' => 'USD',
            'VN' => 'VND',
            'GA' => 'XAF',
            'HT' => 'HTG',
            'GY' => 'GYD',
            'GM' => 'GMD',
            'GH' => 'GHS',
            'GP' => 'EUR',
            'GT' => 'GTQ',
            'GF' => 'EUR',
            'GN' => 'GNF',
            'GW' => 'XOF',
            'DE' => 'EUR',
            'GG' => 'GBP',
            'GI' => 'GIP',
            'HN' => 'HNL',
            'HK' => 'HKD',
            'GD' => 'XCD',
            'GL' => 'DKK',
            'GR' => 'EUR',
            'GE' => 'GEL',
            'GU' => 'USD',
            'DK' => 'DKK',
            'JE' => 'GBP',
            'DJ' => 'DJF',
            'DM' => 'XCD',
            'DO' => 'DOP',
            'CD' => 'CDF',
            'EU' => 'EUR',
            'EG' => 'EGP',
            'ZM' => 'ZMW',
            'EH' => 'MAD',
            'ZW' => 'ZWL',
            'IL' => 'ILS',
            'IN' => 'INR',
            'ID' => 'IDR',
            'JO' => 'JOD',
            'IQ' => 'IQD',
            'IR' => 'IRR',
            'IE' => 'EUR',
            'IS' => 'ISK',
            'ES' => 'EUR',
            'IT' => 'EUR',
            'YE' => 'YER',
            'CV' => 'CVE',
            'KZ' => 'KZT',
            'KY' => 'KYD',
            'KH' => 'KHR',
            'CM' => 'XAF',
            'CA' => 'CAD',
            'QA' => 'QAR',
            'KE' => 'KES',
            'CY' => 'EUR',
            'KG' => 'KGS',
            'KI' => 'AUD',
            'TW' => 'TWD',
            'KP' => 'KPW',
            'CN' => 'CNY',
            'CC' => 'AUD',
            'CO' => 'COP',
            'KM' => 'KMF',
            'CR' => 'CRC',
            'CI' => 'XOF',
            'CU' => 'CUP',
            'KW' => 'KWD',
            'CW' => 'ANG',
            'LA' => 'LAK',
            'LV' => 'EUR',
            'LS' => 'LSL',
            'LR' => 'LRD',
            'LB' => 'LBP',
            'LY' => 'LYD',
            'LT' => 'EUR',
            'LI' => 'CHF',
            'LU' => 'EUR',
            'MU' => 'MUR',
            'MR' => 'MRU',
            'MG' => 'MGA',
            'YT' => 'EUR',
            'MO' => 'MOP',
            'MK' => 'MKD',
            'MW' => 'MWK',
            'MY' => 'MYR',
            'ML' => 'XOF',
            'MV' => 'MVR',
            'MT' => 'EUR',
            'MA' => 'MAD',
            'MQ' => 'EUR',
            'MH' => 'USD',
            'MX' => 'MXN',
            'FM' => 'USD',
            'MZ' => 'MZN',
            'MD' => 'MDL',
            'MC' => 'EUR',
            'MN' => 'MNT',
            'MS' => 'XCD',
            'MM' => 'MMK',
            'NA' => 'NAD',
            'NR' => 'AUD',
            'NP' => 'NPR',
            'NE' => 'XOF',
            'NG' => 'NGN',
            'NL' => 'EUR',
            'NI' => 'NIO',
            'NU' => 'NZD',
            'NZ' => 'NZD',
            'NC' => 'XPF',
            'NO' => 'NOK',
            'AE' => 'AED',
            'OM' => 'OMR',
            'BV' => 'NOK',
            'IM' => 'GBP',
            'CK' => 'NZD',
            'NF' => 'AUD',
            'CX' => 'AUD',
            'PN' => 'NZD',
            'SH' => 'SHP',
            'PK' => 'PKR',
            'PW' => 'USD',
            'PS' => 'ILS',
            'PA' => 'PAB',
            'PG' => 'PGK',
            'PY' => 'PYG',
            'PE' => 'PEN',
            'PL' => 'PLN',
            'PT' => 'EUR',
            'PR' => 'USD',
            'CG' => 'XAF',
            'KR' => 'KRW',
            'RE' => 'EUR',
            'RU' => 'RUB',
            'RW' => 'RWF',
            'RO' => 'RON',
            'SV' => 'USD',
            'WS' => 'WST',
            'SM' => 'EUR',
            'ST' => 'STN',
            'SA' => 'SAR',
            'SZ' => 'SZL',
            'MP' => 'USD',
            'SC' => 'SCR',
            'BL' => 'EUR',
            'MF' => 'EUR',
            'PM' => 'EUR',
            'SN' => 'XOF',
            'VC' => 'XCD',
            'KN' => 'XCD',
            'LC' => 'XCD',
            'RS' => 'RSD',
            'SG' => 'SGD',
            'SX' => 'ANG',
            'SY' => 'SYP',
            'SK' => 'EUR',
            'SI' => 'EUR',
            'SB' => 'SBD',
            'SO' => 'SOS',
            'SD' => 'SDG',
            'SR' => 'SRD',
            'US' => 'USD',
            'SL' => 'SLL',
            'TJ' => 'TJS',
            'TH' => 'THB',
            'TZ' => 'TZS',
            'TC' => 'USD',
            'TG' => 'XOF',
            'TK' => 'NZD',
            'TO' => 'TOP',
            'TT' => 'TTD',
            'TV' => 'AUD',
            'TN' => 'TND',
            'TM' => 'TMT',
            'TR' => 'TRY',
            'UG' => 'UGX',
            'UZ' => 'UZS',
            'UA' => 'UAH',
            'WF' => 'XPF',
            'UY' => 'UYU',
            'FO' => 'DKK',
            'FJ' => 'FJD',
            'PH' => 'PHP',
            'FI' => 'EUR',
            'FK' => 'FKP',
            'FR' => 'EUR',
            'PF' => 'XPF',
            'TF' => 'EUR',
            'HM' => 'AUD',
            'HR' => 'EUR',
            'CF' => 'XAF',
            'TD' => 'XAF',
            'ME' => 'EUR',
            'CZ' => 'CZK',
            'CL' => 'CLP',
            'CH' => 'CHF',
            'SE' => 'SEK',
            'SJ' => 'NOK',
            'LK' => 'LKR',
            'EC' => 'USD',
            'GQ' => 'XAF',
            'ER' => 'ERN',
            'EE' => 'EUR',
            'ET' => 'ETB',
            'ZA' => 'ZAR',
            'GS' => 'GBP',
            'SS' => 'SSP',
            'JM' => 'JMD',
            'JP' => 'JPY',
        );
        return $countries[mb_trim(mb_strtoupper($country))] ?? 'EUR';
    }

    public static function checkRequiredData(Company $company)
    {
        $counter = 0;
        $result = [
            'confidential' => false,
            'offer' => false,
            'country' => false
        ];
        if ($company->getConfidentialSignedAt() === null) {
            $result['confidential'] = true;
            $counter++;
        }
        if ($company->getOfferSignedAt() === null) {
            $result['offer'] = true;
            $counter++;
        }
        if (empty($company->getCurrency()) || empty($company->getCountry())) {
            $result['country'] = true;
            $counter++;
        }
        if ($counter <= 0) {
            return null;
        }
        return $result;
    }

    public static function getCompanyDemoBalance($currency)
    {
        $currency = mb_strtoupper($currency);
        if ($currency == 'KZT') {
            return Money::KZT(900); //9kzt
        } elseif ($currency == 'BYN') {
            return Money::BYN(3);
        } elseif ($currency == 'UZS') {
            return Money::UZS(16500); //165 uzs
        } elseif ($currency == 'RUB') {
            return Money::RUB(100); //1 rub
        }
        return Money::EUR(3); //0.03 EUR
    }

    public static function getCompanyBaseTariff(Company $company)
    {
        $currency = mb_strtoupper($company->getCurrency());
        if ($currency == 'KZT') {
            return Money::KZT(300); //3.0 kzt
        } elseif ($currency == 'BYN') {
            return Money::BYN(1); //0.01 byn
        } elseif ($currency == 'UZS') {
            return Money::UZS(5500); //55.00 uzs
        } elseif ($currency == 'RUB') {
            return Money::RUB(033); // 0.33 rub
        }
        return Money::EUR(1); //0.01 EUR
    }

    public static function getCompanyBaseTariffByDealerBalance(Company $dealer)
    {
        $currency = $dealer->getBalance()->getCurrency()->getCode();
        if ($currency == 'KZT') {
            return Money::KZT(300); //3.0 kzt
        } elseif ($currency == 'BYN') {
            return Money::BYN(1); //0.01 byn
        } elseif ($currency == 'UZS') {
            return Money::UZS(5500); //55.00 uzs
        } elseif ($currency == 'RUB') {
            return Money::RUB(033); // 0.33 rub
        }
        return Money::EUR(1); //0.01 EUR
    }

    public static function checkBalance(Company $company, $entityManager)
    {
        $checkCompany = $company;
        if ($company->getParent() === null && !$company->isDealer()) {
            $cost = $entityManager->getRepository(CObject::class)->totalCostActiveObjects($company, 1);
        } elseif ($company->isDealer() && $company->getParent() === null) {
            $cost = $entityManager->getRepository(CObject::class)->totalCostActiveObjectsByDealer($company, 1);
        } else {
            $cost = $entityManager->getRepository(CObject::class)->totalCostActiveObjectsByDealer($company->getParent(), 1);
            $checkCompany = $company->getParent();
        }
        if ($cost->greaterThan($checkCompany->getBalance())) {
            throw new BadBalance();
        }
        return true;
    }
}
