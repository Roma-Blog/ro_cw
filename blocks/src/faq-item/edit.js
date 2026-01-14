import { __ } from '@wordpress/i18n';
import { 
  useBlockProps,
  RichText,
  InnerBlocks
} from '@wordpress/block-editor';
import { 
  TextControl
} from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { 
    question = '',
    answer = '',
  } = attributes;
  
  const blockProps = useBlockProps({
    className: 'faq-item'
  });


  return (
    <div {...blockProps}>
      <div className="faq-item-content">
        <RichText
          tagName="h3"
          className="faq-question"
          value={question}
          onChange={(value) => setAttributes({ question: value })}
          placeholder={__('Вопрос  ...', 'my-theme')}
          allowedFormats={[]}
        />
        
        <RichText
          tagName="p"
          className="faq-answer"
          value={answer}
          onChange={(value) => setAttributes({ answer: value })}
          placeholder={__('Ответ...', 'my-theme')}
        />
      </div>
    </div>
  );
}