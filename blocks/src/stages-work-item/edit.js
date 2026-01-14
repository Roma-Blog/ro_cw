import { __ } from '@wordpress/i18n';
import { 
  useBlockProps,
  RichText,
} from '@wordpress/block-editor';
import {} from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { 
    title = '',
    description = '',
  } = attributes;
  
  const blockProps = useBlockProps({
    className: 'stage-work-item'
  });


  return (
    <div {...blockProps}>
      <div className="stage-work-item-content">
        <RichText
          tagName="h3"
          className="stage-work-item__title"
          value={title}
          onChange={(value) => setAttributes({ title: value })}
          placeholder={__('Заголовок...', 'my-theme')}
          allowedFormats={[]}
        />
        
        <RichText
          tagName="p"
          className="stage-work-item__description"
          value={description}
          onChange={(value) => setAttributes({ description: value })}
          placeholder={__('Описание...', 'my-theme')}
        />
      </div>
    </div>
  );
}