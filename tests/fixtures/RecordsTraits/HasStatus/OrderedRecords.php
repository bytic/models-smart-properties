<?php

namespace ByTIC\Models\SmartProperties\Tests\Fixtures\RecordsTraits\HasStatus;

class OrderedRecords extends Records
{
    public function getStatusNames()
    {
        return ['Applicant', 'Allocated'];
    }
}
