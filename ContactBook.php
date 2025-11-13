<?php

require_once 'Contact.php';

/**
 * Class ContactBook
 * คลาสสำหรับจัดการระบบค้นหาและจัดเก็บรายชื่อติดต่อ
 */
class ContactBook
{
    private array $contacts = [];

    /**
     * Constructor - สร้างข้อมูลตัวอย่าง
     */
    public function __construct()
    {
        $this->initializeSampleData();
    }

    /**
     * เพิ่มข้อมูลตัวอย่างเริ่มต้น
     */
    private function initializeSampleData(): void
    {
        $this->contacts = [
            new Contact(1, 'สมชาย ใจดี', '0812345678', 'somchai@email.com', '123 ถนนสุขุมวิท กรุงเทพฯ 10110', 'บริษัท เทคโนโลยี จำกัด'),
            new Contact(2, 'สมหญิง รักสวย', '0823456789', 'somsying@email.com', '456 ถนนพระราม 4 กรุงเทพฯ 10120', 'ห้างหุ้นส่วน การค้า'),
            new Contact(3, 'วิชัย มั่นคง', '0834567890', 'wichai@email.com', '789 ถนนศรีนครินทร์ กรุงเทพฯ 10260', 'บริษัท คอนซัลติ้ง จำกัด'),
            new Contact(4, 'มานี มีเงิน', '0845678901', 'manee@email.com', '321 ถนนรัชดาภิเษก กรุงเทพฯ 10310', 'ธนาคารแห่งประเทศไทย'),
            new Contact(5, 'สุดา ขยัน', '0856789012', 'suda@email.com', '654 ถนนสาทร กรุงเทพฯ 10120', 'บริษัท การเงิน จำกัด'),
            new Contact(6, 'ประยุทธ์ เก่งมาก', '0867890123', 'prayut@email.com', '987 ถนนเพชรบุรี กรุงเทพฯ 10400', 'บริษัท ไอที โซลูชั่น จำกัด'),
            new Contact(7, 'อรุณี สวยงาม', '0878901234', 'arunee@email.com', '147 ถนนวิภาวดี กรุงเทพฯ 10900', 'โรงพยาบาลเอกชน'),
            new Contact(8, 'ธนา รวยเงิน', '0889012345', 'thana@email.com', '258 ถนนพหลโยธิน กรุงเทพฯ 10220', 'บริษัท การตลาด จำกัด'),
        ];
    }

    /**
     * ค้นหารายชื่อติดต่อ
     */
    public function search(string $keyword = ''): array
    {
        if (empty($keyword)) {
            return $this->contacts;
        }

        $keyword = mb_strtolower($keyword);
        $results = [];

        foreach ($this->contacts as $contact) {
            if (
                mb_stripos($contact->getName(), $keyword) !== false ||
                mb_stripos($contact->getPhone(), $keyword) !== false ||
                mb_stripos($contact->getEmail(), $keyword) !== false ||
                mb_stripos($contact->getCompany(), $keyword) !== false
            ) {
                $results[] = $contact;
            }
        }

        return $results;
    }

    /**
     * ดึงข้อมูลรายชื่อติดต่อจาก ID
     */
    public function getContactById(int $id): ?Contact
    {
        foreach ($this->contacts as $contact) {
            if ($contact->getId() === $id) {
                return $contact;
            }
        }
        return null;
    }

    /**
     * ดึงรายชื่อติดต่อทั้งหมด
     */
    public function getAllContacts(): array
    {
        return $this->contacts;
    }

    /**
     * เพิ่มรายชื่อติดต่อใหม่
     */
    public function addContact(Contact $contact): void
    {
        $this->contacts[] = $contact;
    }

    /**
     * นับจำนวนรายชื่อติดต่อทั้งหมด
     */
    public function getTotalContacts(): int
    {
        return count($this->contacts);
    }
}
