import { __ } from '@wordpress/i18n';
import { 
  InnerBlocks,
  RichText,
} from '@wordpress/block-editor';
import { 

} from '@wordpress/components';

const ALLOWED_BLOCKS = ['my-theme/benefit-item'];

const TEMPLATE = [
  ['my-theme/benefit-item', { 
    title: __('Первое преимущество', 'my-theme'),
    description: __('Описание первого преимущества', 'my-theme')
  }],
  ['my-theme/benefit-item', { 
    title: __('Второе преимущество', 'my-theme'),
    description: __('Описание второго преимущества', 'my-theme')
  }],
  ['my-theme/benefit-item', { 
    title: __('Третье преимущество', 'my-theme'),
    description: __('Описание третьего преимущества', 'my-theme')
  }],
];

export default function Edit({ attributes, setAttributes }) {
  const { title = "Преимущества"} = attributes;
  
  return (
    <>
      <div className="benefits-block">
          <RichText
          tagName="h2"
          className=""
          value={title}
          onChange={(value) => setAttributes({ title: value })}
          placeholder={__('Заголовок блока...', 'my-theme')}
          allowedFormats={[]}
          />
        <div className="benefits-container">
          <InnerBlocks
            allowedBlocks={ALLOWED_BLOCKS}
            template={TEMPLATE}
            templateLock={false}
            orientation="horizontal"
            renderAppender={() => (
              <div className="benefits-appender">
                <InnerBlocks.ButtonBlockAppender 
                  label={__('Добавить преимущество', 'my-theme')}
                />
              </div>
            )}
          />
        </div>
      </div>
    </>
  );
}