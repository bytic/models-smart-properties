<?php

namespace ByTIC\Models\SmartProperties\Tests\Definitions\Builders;

use ByTIC\Models\SmartProperties\Definitions\Builders\FolderBuilders;
use ByTIC\Models\SmartProperties\Tests\AbstractTest;
use ByTIC\Models\SmartProperties\Tests\Fixtures\RecordsTraits\HasStatus\DefaultStatusRecords;
use ByTIC\Models\SmartProperties\Tests\Fixtures\RecordsTraits\HasStatus\OrderedRecords;
use ByTIC\Models\SmartProperties\Tests\Fixtures\RecordsTraits\HasStatus\Records as StatusRecords;
use ByTIC\Models\SmartProperties\Tests\Fixtures\RecordsTraits\HasTypes\Records as TypeRecords;

class FolderBuildersTest extends AbstractTest
{
    public function testOrderDoesNotDependOnTheDisk()
    {
        foreach (['ksort', 'krsort'] as $diskOrder) {
            $statuses = $this->builder($diskOrder)::create(new StatusRecords(), 'status');
            self::assertSame(['allocated', 'applicant'], array_keys($statuses->getItems()));
            self::assertSame('allocated', $statuses->getDefaultValue());

            $types = $this->builder($diskOrder)::create(new TypeRecords(), 'type');
            self::assertSame(['custom-tournament', 'individual', 'relay'], array_keys($types->getItems()));
        }
    }

    public function testManagerChoosesTheOrder()
    {
        $statuses = $this->builder('ksort')::create(new OrderedRecords(), 'status');
        self::assertSame(['applicant', 'allocated'], array_keys($statuses->getItems()));
        self::assertSame('applicant', $statuses->getDefaultValue());
    }

    public function testManagerChoosesTheDefault()
    {
        self::assertSame('applicant', $this->builder('ksort')::create(new DefaultStatusRecords(), 'status')->getDefaultValue());
    }

    /**
     * A builder for a disk that lists its files in the order of a sort function
     */
    private function builder(string $sort): FolderBuilders
    {
        $builder = new class () extends FolderBuilders {
            public static $sort;

            protected function findFiles($directory): iterable
            {
                $files = iterator_to_array(parent::findFiles($directory));
                (static::$sort)($files);

                return $files;
            }
        };
        $builder::$sort = $sort;

        return $builder;
    }
}
