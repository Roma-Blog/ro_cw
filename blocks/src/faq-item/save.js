import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function Save({ attributes }) {
  const { 
    question = '', 
    answer = '',
  } = attributes;
  
  const blockProps = useBlockProps.save({
    className: 'faq-item'
  });

  return (
    <div {...blockProps}>
        <details className="faq-item__content">
            <summary className="faq-item__question">
              <RichText.Content
              tagName="span"
              className="faq-item__question-text"
              value={question}
              />
              <div className="faq-item__icon">
                <span className="faq-item__icon-line faq-item__icon-line--1"></span>
                <span className="faq-item__icon-line faq-item__icon-line--2"></span>
              </div>
            </summary>
            
            <RichText.Content
            tagName="p"
            className="faq-item__answer"
            value={answer}
            />
        </details>
    </div>
  );
}