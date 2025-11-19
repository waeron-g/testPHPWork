<?php

namespace App\Service\ValidatorWorkers;

class FormatValidator implements ValidatorInterface
{
        public static function format(string $type, string $format, string $rawValue):string
        {
            switch ($type)
            {
                case 'number':
                    return self::formatNumber($format, $rawValue);
                case 'date':
                    return self::formatDate($format, $rawValue);
                default:
                    return $rawValue;
            }
        }

        protected static function formatNumber(string $format, string $rawValue) : string
        {
            $formatedValue = sprintf($format, $rawValue);
            return $formatedValue;
        }

        protected static function formatDate(string $format, string $rawValue) : string
        {
            $dateTime = \DateTime::createFromFormat('d.m.Y', $rawValue);
            $formatedDate = $dateTime->format($format);
            if (\DateTime::createFromFormat($format, $formatedDate) !== false)
                return $formatedDate;
            return $rawValue;
        }
}