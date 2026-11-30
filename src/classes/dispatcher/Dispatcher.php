<?php

declare (strict_types=1);

namespace iutnc\deefy\dispatcher;
use iutnc\deefy\exceptions\DispatcherException;
use iutnc\deefy\Layout;

class Dispatcher
{

    protected ?string $action = null;
    protected array $actions = [];

    public function __construct()
    {
        $this->action = $_GET['action'] ?? 'default';
    }

    public function addDispatch(string $action, string $action_class): Dispatcher
    {
        $this->actions[$action] = $action_class;
        return $this;
    }

    /**
     * @throws DispatcherException
     */
    public function run(): string
        {
            if (array_key_exists($this->action, $this->actions)) {
                $action_class = $this->actions[$this->action];
                $action_instance = new $action_class();
                $content = $action_instance->execute();
                return Layout::render($action_instance->getTitle(), $content);
            }
            throw new DispatcherException("Action '{$this->action}' not found");
        }
}