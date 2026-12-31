/**
 * Nova's Repeater can't depend on another field: its form component lacks the mixin that syncs a
 * field when the fields it depends on change. This registers "dependent-repeater-field", Nova's
 * Repeater with that mixin, for Igne\Nova\Fields\DependentRepeater. It also stops at the field's
 * "maxRows", if it has one: the add button hides once the rows reach it. Nova's template always
 * renders that button, so it is hidden through the element that holds it, right after the rows.
 * Nova registers its own fields after the booting callbacks run, so the component is built once it
 * is first rendered.
 */
Nova.booting(function (app) {
    app.component(
        'FormDependentRepeaterField',
        Vue.defineAsyncComponent(function () {
            var Repeater = app.component('FormRepeaterField');
            var fill = Repeater.methods.fill;
            var addItem = Repeater.methods.addItem;

            return Promise.resolve({
                extends: Repeater,
                mixins: [LaravelNova.DependentFormField],
                mounted: function () {
                    this.toggleAddButton();
                },
                updated: function () {
                    this.toggleAddButton();
                },
                methods: Object.assign({}, Repeater.methods, {
                    /** Keep the rows filled in so far when the field is synced. */
                    setInitialValue: function () {
                        if (this.syncedField === null) {
                            LaravelNova.DependentFormField.methods.setInitialValue.call(this);
                        }
                    },

                    /** Send the rows only while the field is shown. */
                    fill: function (formData) {
                        if (this.currentlyIsVisible) {
                            fill.call(this, formData);
                        }
                    },

                    /** Add a row, unless the rows already reach the field's maximum. */
                    addItem: function (repeatableType) {
                        if (!this.hasMaxRows) {
                            addItem.call(this, repeatableType);
                        }
                    },

                    /** Hide the add button while the rows reach the field's maximum. */
                    toggleAddButton: function () {
                        var rows = this.$el instanceof Element
                            ? this.$el.querySelector('[dusk="' + this.fieldAttribute + '"]')
                            : null;
                        var addButton = rows ? rows.nextElementSibling : null;

                        if (addButton) {
                            addButton.style.display = this.hasMaxRows ? 'none' : '';
                        }
                    },
                }),
                computed: Object.assign({}, Repeater.computed, {
                    /** Whether the rows reach the field's maximum. */
                    hasMaxRows: function () {
                        var maxRows = this.currentField.maxRows;

                        return typeof maxRows === 'number' && this.value.length >= maxRows;
                    },
                }),
            });
        }),
    );
});
