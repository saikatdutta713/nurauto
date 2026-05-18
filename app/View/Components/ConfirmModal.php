<?php

namespace App\View\Components;

use Illuminate\View\Component;

class ConfirmModal extends Component
{
    public $id;
    public $action;
    public $title;
    public $message;
    public $btnText;
    public $btnClass;
    public $icon;
    public $confirmText;
    public $confirmBtnClass;
    public $method;

    /**
     * Create the component instance.
     *
     * @param  string|null  $action
     * @param  string|null  $id
     * @param  string|null  $title
     * @param  string|null  $message
     * @param  string|null  $btnText
     * @param  string|null  $btnClass
     * @param  string|null  $icon
     * @param  string|null  $confirmText
     * @param  string|null  $confirmBtnClass
     * @param  string|null  $method
     */
    public function __construct(
        $action = '#',
        $id = null,
        $title = 'Are you sure?',
        $message = 'This action cannot be undone.',
        $btnText = 'Confirm',
        $btnClass = 'btn-danger',
        $icon = 'fas fa-exclamation-triangle',
        $confirmText = 'Yes, Confirm',
        $confirmBtnClass = 'btn-primary',
        $method = null
    ) {
        $this->id = $id ?: 'confirm-' . uniqid();
        $this->action = $action;
        $this->title = $title;
        $this->message = $message;
        $this->btnText = $btnText;
        $this->btnClass = $btnClass;
        $this->icon = $icon;
        $this->confirmText = $confirmText;
        $this->confirmBtnClass = $confirmBtnClass;
        $this->method = $method; // e.g. 'DELETE', 'PUT' or null for POST
    }

    public function render()
    {
        return view('components.confirm-modal');
    }
}
