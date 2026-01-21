<?php

namespace App\Core;

use Smarty;

/**
 * Класс для работы с шаблонами Smarty
 */
class View
{
    /**
     * Инициализирует Smarty и настраивает пути для шаблонов
     *
     * @param Smarty $smarty Экземпляр Smarty. Если не указан, создается новый
     */
    public function __construct(
        private Smarty $smarty = new Smarty()
    ) {
        $config = Config::get('app');

        $this->smarty->setTemplateDir($config['templates_path']);
        $this->smarty->setCompileDir($config['compile_path']);
        $this->smarty->setCacheDir($config['cache_path']);
        $this->smarty->escape_html = true;

        $this->smarty->registerPlugin(
            'modifier',
            'startswith',
            static function (string $string, string $prefix): bool {
                return strncmp($string, $prefix, strlen($prefix)) === 0;
            }
        );
    }

    /**
     * Рендерит шаблон
     *
     * @param string               $template Шаблон относительно templates/
     * @param array<string, mixed> $data     Данные для передачи в шаблон
     * @return void
     */
    public function render(string $template, array $data = []): void
    {
        foreach ($data as $key => $value) {
            $this->smarty->assign($key, $value);
        }

        $this->smarty->display($template);
    }

    /**
     * Возвращает экземпляр Smarty для низкоуровневого рендеринга
     *
     * @return Smarty
     */
    public function getSmarty(): Smarty
    {
        return $this->smarty;
    }
}
