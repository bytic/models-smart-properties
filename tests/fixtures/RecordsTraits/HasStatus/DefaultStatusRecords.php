<?php

namespace ByTIC\Models\SmartProperties\Tests\Fixtures\RecordsTraits\HasStatus;

class DefaultStatusRecords extends Records
{
    public function getDefaultStatus()
    {
        return 'applicant';
    }
}
