# models-smart-properties

[![Latest Version on Packagist](https://img.shields.io/packagist/v/bytic/models-smart-properties.svg?style=flat-square)](https://packagist.org/packages/bytic/models-smart-properties)
[![Latest Stable Version](https://poser.pugx.org/bytic/models-smart-properties/v/stable)](https://packagist.org/packages/bytic/models-smart-properties)
[![Latest Unstable Version](https://poser.pugx.org/bytic/models-smart-properties/v/unstable)](https://packagist.org/packages/bytic/models-smart-properties)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)

[![Build Status](https://img.shields.io/travis/ByTIC/models-smart-properties/master.svg?style=flat-square)](https://travis-ci.org/ByTIC/models-smart-properties)
[![SensioLabsInsight](https://img.shields.io/sensiolabs/i/dcfd7d58-32ae-4514-990a-3873ad88ad59.svg?style=flat-square)](https://insight.sensiolabs.com/projects/dcfd7d58-32ae-4514-990a-3873ad88ad59)
[![Quality Score](https://img.shields.io/scrutinizer/g/bytic/models-smart-properties.svg?style=flat-square)](https://scrutinizer-ci.com/g/bytic/models-smart-properties)
[![StyleCI](https://styleci.io/repos/96218443/shield?branch=master)](https://styleci.io/repos/96218443)
[![Total Downloads](https://img.shields.io/packagist/dt/bytic/models-smart-properties.svg?style=flat-square)](https://packagist.org/packages/bytic/models-smart-properties)

## Order and default value

The values of a property, for example the classes in `Statuses/`, are sorted by the names of their files. A record without a value gets the first one. To choose another order or default, add methods to the records class:

```php
public function getStatusNames(): array
{
    return ['Pending', 'Approved']; // names of the classes, others follow
}

public function getDefaultStatus(): string
{
    return 'pending'; // name of the status
}
```
