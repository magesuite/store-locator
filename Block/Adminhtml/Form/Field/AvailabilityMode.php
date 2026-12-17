<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Block\Adminhtml\Form\Field;

class AvailabilityMode extends \Magento\Config\Block\System\Config\Form\Field
{
    protected function _getElementHtml(\Magento\Framework\Data\Form\Element\AbstractElement $element): string
    {
        $html = sprintf(
            '%s%s%s%s',
            $this->getBeforeElementLabelHtml($element),
            $this->getInputsHtml($element),
            (string)$element->getAfterElementJs(),
            $this->getAfterElementLabelHtml($element)
        );

        return $this->getContainerHtml($html);
    }

    protected function getBeforeElementLabelHtml(\Magento\Framework\Data\Form\Element\AbstractElement $element): string
    {
        $beforeElementHtml = $element->getBeforeElementHtml();

        if (!$beforeElementHtml) {
            return '';
        }

        return sprintf(
            '<label class="addbefore" for="%s">%s</label>',
            $element->getHtmlId(),
            $beforeElementHtml
        );
    }

    protected function getAfterElementLabelHtml(\Magento\Framework\Data\Form\Element\AbstractElement $element): string
    {
        $afterElementHtml = $element->getAfterElementHtml();

        if (!$afterElementHtml) {
            return '';
        }

        return sprintf(
            '<label class="addafter" for="%s">%s</label>',
            $element->getHtmlId(),
            $afterElementHtml
        );
    }

    protected function getInputsHtml(\Magento\Framework\Data\Form\Element\AbstractElement $element): string
    {
        $html = '';

        foreach ($element->getValues() as $value) {
            $html .= $this->getHtmlForInputByValue($value, $element);
        }

        return $html;
    }

    protected function getHtmlForInputByValue(array $value, \Magento\Framework\Data\Form\Element\AbstractElement $element): string
    {
        $isChecked = $value['value'] == $element->getEscapedValue();
        $inputId = sprintf('%s_%s', $element->getHtmlId(), $value['value']);
        $input = sprintf(
            '<input class="mode" type="radio" id="%s" %s name="%s" value="%s" aria-describedby="%s_explanation" %s/>',
            $this->_escaper->escapeHtmlAttr($inputId),
            $isChecked ? 'checked="checked"' : '',
            $this->_escaper->escapeHtmlAttr($element->getName()),
            $this->_escaper->escapeHtmlAttr($value['value']),
            $this->_escaper->escapeHtmlAttr($inputId),
            $element->serialize(['disabled'])
        );

        return $this->getWrappingHtml(sprintf('%s%s', $input, $this->getContent($value, $inputId)), $isChecked);
    }

    protected function getContent(array $value, string $inputId): string
    {
        return sprintf(
            '<h4><label for="%1$s">%2$s</label></h4><img src="%3$s" alt="" /><div class="cs_stores_availability_mode_explanation" id="%1$s_explanation">%4$s</div>',
            $this->_escaper->escapeHtmlAttr($inputId),
            $this->_escaper->escapeHtml((string)$value['label']),
            $this->_escaper->escapeUrl($this->getViewFileUrl($value['image'])),
            $this->_escaper->escapeHtml((string)$value['description'])
        );
    }

    protected function getWrappingHtml(string $content, bool $isChecked): string
    {
        return sprintf(
            '<div class="cs_stores_availability_mode %s">%s</div>',
            $isChecked ? 'active' : 'inactive',
            $content
        );
    }

    protected function getContainerHtml(string $content): string
    {
        return sprintf('<div class="cs_stores_availability_mode_container">%s</div>', $content);
    }
}
