import { __ } from '@wordpress/i18n';
import { 
  useBlockProps, 
  InnerBlocks,
  RichText,
  InspectorControls 
} from '@wordpress/block-editor';
import { 
  PanelBody, 
  TextControl
} from '@wordpress/components';

const ALLOWED_BLOCKS = ['my-theme/faq-item'];

const TEMPLATE = [
  ['my-theme/faq-item', { 
    question: __('Первый вопрос', 'my-theme'),
    answer: __('Ответ на первый вопрос', 'my-theme')
  }],
  ['my-theme/faq-item', { 
    question: __('Второй вопрос', 'my-theme'),
    answer: __('Ответ на второй вопрос', 'my-theme')
  }],
];

export default function Edit({ attributes, setAttributes }) {
  const { title = "FAQ"} = attributes;
  
  const blockProps = useBlockProps({
    className: `faq-block`
  });


  return (
    <>

      <div {...blockProps}>
          <RichText
          tagName="h2"
          className=""
          value={title}
          onChange={(value) => setAttributes({ title: value })}
          placeholder={__('Заголовок блока...', 'my-theme')}
          allowedFormats={[]}
          />
        <div className="faq-container">
          <InnerBlocks
            allowedBlocks={ALLOWED_BLOCKS}
            template={TEMPLATE}
            templateLock={false}
            orientation="horizontal"
            renderAppender={() => (
              <div className="faq-appender">
                <InnerBlocks.ButtonBlockAppender 
                  label={__('Добавить вопрос', 'my-theme')}
                />
              </div>
            )}
          />
        </div>
      </div>
    </>
  );
}