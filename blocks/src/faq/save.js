import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';

export default function Save({ attributes }) {
  const { title = "FAQ" } = attributes;

  return (
    <section className='ro_faq'>
      <div className="ro_faq__container">
        <h2 className='ro_faq__title'>{title}</h2>
        <div className="ro_faq__list">
          <InnerBlocks.Content />
        </div>
      </div>
    </section>
  );
}