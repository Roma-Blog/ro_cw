import { __ } from '@wordpress/i18n';
import { 
    TextControl, 
    PanelBody, 
    PanelRow
} from '@wordpress/components';
import { 
    InspectorControls,
    useBlockProps,
    RichText
} from '@wordpress/block-editor';

export default function Edit({ attributes, setAttributes }) {
    const { title, subtitle, textBtn } = attributes;

    return (
        <>
            {/* Боковая панель настроек */}
            <InspectorControls>
                <PanelBody title="Настройки формы" initialOpen={true}>
                    <PanelRow>
                        <div style={{ width: '100%' }}>
                            <TextControl
                                label="Текст кнопки"
                                value={textBtn}
                                onChange={(value) => setAttributes({ textBtn: value })}
                                help="Текст на кнопке отправки"
                            />
                        </div>
                    </PanelRow>
                </PanelBody>
            </InspectorControls>

            <div {...useBlockProps()}>
                <div className='form-order-editor'>
                    <div className='form-grid'>
                        <div className='form-left-block'>
                            <RichText
                                tagName="h2"
                                value={title}
                                onChange={(value) => setAttributes({ title: value })}
                                placeholder={__('Введите заголовок формы...', 'my-theme')}
                                allowedFormats={['core/bold', 'core/italic', 'core/link']}
                                className="form-title-editor"
                            />
                            
                            <RichText
                                tagName="p"
                                value={subtitle}
                                onChange={(value) => setAttributes({ subtitle: value })}
                                placeholder={__('Введите описание формы...', 'my-theme')}
                                allowedFormats={['core/bold', 'core/italic', 'core/link']}
                                className="form-subtitle-editor"
                            />
                        </div>
                        <div className='form-right-block'>
                            <div className="form-fields">
                                <div className="form-field">
                                    <label>Имя *</label>
                                    <input 
                                        type="text" 
                                        placeholder="Ваше имя" 
                                        disabled 
                                        className="disabled-field"
                                    />
                                </div>
                                <div className="form-field">
                                    <label>Телефон *</label>
                                    <input 
                                        type="tel" 
                                        placeholder="+7 (___) ___-__-__" 
                                        disabled 
                                        className="disabled-field"
                                    />
                                </div>
                            </div>
                            
                            <button className="btn-preview" type="button" disabled>
                                {textBtn || __('Отправить', 'my-theme')}
                            </button>
                        </div>
                    </div>
                    
                    <div className="editor-notice">
                        <small>Это предпросмотр формы. Для настройки заголовка и текста формы.</small>
                    </div>
                </div>
            </div>
        </>
    );
}