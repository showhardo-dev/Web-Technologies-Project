<?php

class Validator
{
    const DESIGNATIONS = ['Shelter Manager', 'Assistant Manager', 'Care Coordinator', 'Adoption Officer', 'Inventory Officer'];
    const SHIFTS = ['Morning', 'Evening', 'Night'];
    const WORK_AREAS = ['Animal Care', 'Adoption Requests', 'Inventory'];

    public static function fullName($value)
    {
        if (empty($value)) {
            return 'Name cannot be empty';
        }

        if (!preg_match('/^[A-Za-z ]+$/', $value)) {
            return 'Name should contain only letters';
        }

        return '';
    }

    public static function email($value)
    {
        if (empty($value)) {
            return 'Email cannot be empty';
        }

        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return 'Enter a valid email address';
        }

        return '';
    }

    public static function phone($value)
    {
        if (empty($value)) {
            return 'Phone number cannot be empty';
        }

        if (!ctype_digit($value)) {
            return 'Phone number must contain only digits';
        }

        if (!preg_match('/^01[3-9][0-9]{8}$/', $value)) {
            return 'Phone must be 11 digits and start with 013-019 (e.g. 017XXXXXXXX)';
        }

        return '';
    }

    public static function password($value)
    {
        if (empty($value)) {
            return 'Password cannot be empty';
        }

        if (strlen($value) < 6) {
            return 'Password must contain at least 6 characters';
        }

        if (!preg_match('/[0-9]/', $value)) {
            return 'Password is too weak (add at least one number)';
        }

        return '';
    }

    public static function confirmPassword($password, $confirm)
    {
        if (empty($confirm)) {
            return 'Please confirm your password';
        }

        if (strcmp($password, $confirm) !== 0) {
            return 'Passwords do not match';
        }

        return '';
    }

    public static function staffId($value)
    {
        if (empty($value)) {
            return 'Staff ID cannot be empty';
        }

        if (!str_starts_with($value, 'STF-') || !ctype_digit(substr($value, 4)) || strlen($value) !== 8) {
            return 'Staff ID must look like STF-1001 (STF- followed by 4 digits)';
        }

        return '';
    }

    public static function designation($value)
    {
        if (!in_array($value, self::DESIGNATIONS)) {
            return 'Please select your designation';
        }

        return '';
    }

    public static function shift($value)
    {
        if (!in_array($value, self::SHIFTS)) {
            return 'Please select a work shift';
        }

        return '';
    }

    public static function joiningDate($value)
    {
        if (empty($value)) {
            return 'Joining date cannot be empty';
        }

        $parts = explode('-', $value);

        if (count($parts) !== 3 || !checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
            return 'Enter a valid joining date';
        }

        if (strtotime($value) > strtotime('today')) {
            return 'Joining date cannot be in the future';
        }

        return '';
    }

    public static function experience($value)
    {
        if ($value === '') {
            return 'Years of experience cannot be empty';
        }

        if (!is_numeric($value) || filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 40]]) === false) {
            return 'Experience must be a whole number between 0 and 40';
        }

        return '';
    }

    public static function nid($value)
    {
        if (empty($value)) {
            return 'NID number cannot be empty';
        }

        if (!ctype_digit($value) || !in_array(strlen($value), [10, 13, 17])) {
            return 'NID must be exactly 10, 13 or 17 digits';
        }

        return '';
    }

    public static function emergencyContact($value, $phone)
    {
        if (empty($value)) {
            return 'Emergency contact cannot be empty';
        }

        if (!preg_match('/^01[3-9][0-9]{8}$/', $value)) {
            return 'Enter a valid 11-digit mobile number';
        }

        if (strcmp($value, $phone) === 0) {
            return 'Emergency contact must be different from your own phone number';
        }

        return '';
    }

    public static function workAreas($values)
    {
        if (!is_array($values) || count($values) === 0) {
            return 'Select at least one work area';
        }

        foreach ($values as $area) {
            if (!in_array($area, self::WORK_AREAS)) {
                return 'Select a valid work area';
            }
        }

        return '';
    }

    public static function address($value)
    {
        if (empty($value)) {
            return 'Address cannot be empty';
        }

        if (strlen($value) < 10) {
            return 'Address must be at least 10 characters long';
        }

        return '';
    }
}
