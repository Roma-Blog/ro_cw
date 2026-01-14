import { InnerBlocks } from '@wordpress/block-editor';

export default function Save({ attributes }) {
  const { title = "Преимущества" } = attributes;

  return (
    <section className='benefits'>
      <div className="benefits__container">
        <h2 className='benefits__title'>{title}</h2>
        <div className="benefits__list">
          <InnerBlocks.Content />
        </div>
      </div>
    </section>
  );
}