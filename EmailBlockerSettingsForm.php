<?php

namespace APP\plugins\generic\emailBlocker;

use PKP\components\forms\FormComponent;
use PKP\components\forms\FieldOptions;

define('FORM_EMAIL_BLOCKER_SETTINGS', 'emailBlockerSettings');

class EmailBlockerSettingsForm extends FormComponent {

	public $id = FORM_EMAIL_BLOCKER_SETTINGS;
	public $method = 'PUT';

	public function __construct($action, $locales, $context) {

		$this->action = $action;
		$this->locales = $locales;

		$options = [];
		foreach ($this->getMailables() as $class => $label) {
			$options[] = [
				'value' => $class,
				'label' => $label,
			];
		}

		$this->addGroup([
			'id' => 'emailBlockersettings',
		], [])
		->addField(new FieldOptions('emailBlockerMailablesSelected', [
			'label' => __('plugins.generic.emailBlocker.settings.mailables'),
			'description' => __('plugins.generic.emailBlocker.settings.mailables.description'),
			'options' => $options,
			'value' => $context->getData('emailBlockerMailablesSelected') ?: [],
			'isOrderable' => false,
			'groupId' => 'emailBlockersettings'
		]));
	}

	public function getMailables(): array
	{
		return [
			'APP\mail\mailables\IssuePublishedNotify'      => __('mailable.issuePublishNotify.name'),
			'APP\mail\mailables\OpenAccessNotify'        	=> __('mailable.openAccessNotify.name'),
			'PKP\mail\mailables\AnnouncementNotify'        => __('mailable.announcementNotify.name'),
			'PKP\mail\mailables\EditorialReminder'         => __('mailable.editorialReminder.name'),
			'PKP\mail\mailables\EditReviewNotify'          => __('mailable.editReviewNotify.name'),
			'PKP\mail\mailables\PublicationVersionNotify'  => __('mailable.publicationVersionNotify.name'),
			'PKP\mail\mailables\StatisticsReportNotify'    => __('mailable.statisticsReportNotify.name'),
		];
	}
}