<?php

namespace App\MessageHandler;

use App\Message\AnalyzeObjectData;
use App\Service\IntervalMonitoringAnalyzer;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class AnalyzeObjectDataHandler
{

    public function __construct(private IntervalMonitoringAnalyzer $intervalMonitoringAnalyzer)
    {
    }

    public function __invoke(AnalyzeObjectData $message): void
    {
        // do something with your message
        // что надо сделать:
        // 1. получить объект под ID
        /// 2. Посмотреть, какой пробег у нас теперь
        /// 3. Поискать в таблице привязок, где объект упоминается
        /// 4. Посмотреть start. Если start у нас указан, то сравнить.
        /// 5. посмотреть на ласт. если не указано - то что-то думать
        /// 6. думаем....можно добавить ласт пробег, туда пишем пробег, когда закрыли последнюю задачу. по графику
        /// тогда можно будет сравнивать и искать что-то
        ///
        /// $t
        $this->intervalMonitoringAnalyzer->analyzeObject($message->objectId);
    }
}
