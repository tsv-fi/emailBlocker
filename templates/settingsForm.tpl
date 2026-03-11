{**
 * plugins/generic/emailBlocker/templates/settingsForm.tpl
 *
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE.
 *
 * Shariff plugin settings form template
 *
 *}

 <tab id="emailBlockerPlugin" label="{translate key="plugins.generic.emailBlocker.settings.title"}">
	<pkp-form
		v-bind="components.{$smarty.const.FORM_EMAIL_BLOCKER_SETTINGS}"
		@set="set"
	/>
</tab>