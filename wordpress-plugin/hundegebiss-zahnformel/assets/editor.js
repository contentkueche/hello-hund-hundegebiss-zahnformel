(function (blocks, blockEditor, components, element, i18n, serverSideRender) {
  "use strict";

  var el = element.createElement;
  var InspectorControls = blockEditor.InspectorControls;
  var PanelBody = components.PanelBody;
  var ToggleControl = components.ToggleControl;
  var ServerSideRender = serverSideRender;

  blocks.registerBlockType("hello-hund/hundegebiss-zahnformel", {
    edit: function (props) {
      return [
        el(
          InspectorControls,
          { key: "settings" },
          el(
            PanelBody,
            { title: i18n.__("Darstellung", "hundegebiss-zahnformel"), initialOpen: true },
            el(ToggleControl, {
              label: i18n.__("Quellenlink anzeigen", "hundegebiss-zahnformel"),
              help: i18n.__(
                "Der optionale Link wird erst nach dieser bewussten Auswahl öffentlich ausgegeben.",
                "hundegebiss-zahnformel"
              ),
              checked: !!props.attributes.showSourceLink,
              onChange: function (value) {
                props.setAttributes({ showSourceLink: !!value });
              }
            })
          )
        ),
        el(ServerSideRender, {
          key: "preview",
          block: "hello-hund/hundegebiss-zahnformel",
          attributes: props.attributes
        })
      ];
    },
    save: function () {
      return null;
    }
  });
})(
  window.wp.blocks,
  window.wp.blockEditor,
  window.wp.components,
  window.wp.element,
  window.wp.i18n,
  window.wp.serverSideRender
);
