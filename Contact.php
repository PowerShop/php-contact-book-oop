<?php

/**
 * Class Contact
 * คลาสสำหรับจัดการข้อมูลรายชื่อติดต่อ
 */
class Contact
{
    private int $id;
    private string $name;
    private string $phone;
    private string $email;
    private string $address;
    private string $company;
    private string $avatar;

    /**
     * Constructor
     */
    public function __construct(
        int $id,
        string $name,
        string $phone,
        string $email = '',
        string $address = '',
        string $company = '',
        string $avatar = ''
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->phone = $phone;
        $this->email = $email;
        $this->address = $address;
        $this->company = $company;
        $this->avatar = $avatar ?: $this->generateAvatar($name);
    }

    /**
     * สร้าง avatar ตัวอักษรจากชื่อ
     */
    private function generateAvatar(string $name): string
    {
        $initials = '';
        $words = explode(' ', $name);
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= mb_substr($word, 0, 1);
            }
        }
        return strtoupper(mb_substr($initials, 0, 2));
    }

    /**
     * Getters
     */
    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getCompany(): string
    {
        return $this->company;
    }

    public function getAvatar(): string
    {
        return $this->avatar;
    }

    /**
     * แปลงข้อมูลเป็น array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'company' => $this->company,
            'avatar' => $this->avatar
        ];
    }

    /**
     * ฟอร์แมตเบอร์โทร
     */
    public function getFormattedPhone(): string
    {
        // แปลงเบอร์โทรเป็นรูปแบบ 0XX-XXX-XXXX
        $phone = preg_replace('/[^0-9]/', '', $this->phone);
        if (strlen($phone) === 10) {
            return substr($phone, 0, 3) . '-' . substr($phone, 3, 3) . '-' . substr($phone, 6);
        }
        return $this->phone;
    }
}
