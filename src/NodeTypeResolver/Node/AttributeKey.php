<?php

declare(strict_types=1);

namespace Rector\NodeTypeResolver\Node;

use PHPStan\Analyser\Scope;

/**
 * @enum
 */
final class AttributeKey
{
    /**
     * Internal php-parser key for String_, Int_ and Float_ nodes to hold original value (with "_" separators etc.)
     */
    public const string RAW_VALUE = 'rawValue';

    /**
     * @see Scope
     */
    public const string SCOPE = 'scope';

    /**
     * Internal php-parser name.
     * Do not change this even if you want!
     */
    public const string ORIGINAL_NODE = 'origNode';

    /**
     * Internal php-parser name.
     * Do not change this even if you want!
     */
    public const string COMMENTS = 'comments';

    /**
     * Internal php-parser name.
     * Do not change this even if you want!
     */
    public const string ORIGINAL_NAME = 'originalName';

    /**
     * Internal php-parser name.
     * Do not change this even if you want!
     */
    public const string NAMESPACED_NAME = 'namespacedName';

    /**
     * @api
     *
     * Internal php-parser name.
     * Do not change this even if you want!
     */
    public const string DOC_INDENTATION = 'docIndentation';

    /**
     * @var string
     * Use often in php-parser
     */
    public const string KIND = 'kind';

    public const string PHP_DOC_INFO = 'php_doc_info';

    public const string IS_REGULAR_PATTERN = 'is_regular_pattern';

    public const string WRAPPED_IN_PARENTHESES = 'wrapped_in_parentheses';

    /**
     * To pass PHP 8.0 attribute FQN names
     */
    public const string PHP_ATTRIBUTE_NAME = 'php_attribute_name';

    /**
     * @api
     *
     * Used internally by php-parser
     */
    public const string DOC_LABEL = 'docLabel';

    /**
     * Prints array in newlined fastion, one item per line
     */
    public const string NEWLINED_ARRAY_PRINT = 'newlined_array_print';

    /**
     * Prints params in newlined fashion, one param per line
     */
    public const string NEWLINED_PARAMS_PRINT = 'newlined_params_print';

    public const string IS_ASSIGNED_TO = 'is_assigned_to';

    public const string IS_GLOBAL_VAR = 'is_global_var';

    public const string IS_STATIC_VAR = 'is_static_var';

    public const string IS_BYREF_VAR = 'is_byref_var';

    /**
     * The variable was passed before to a call by a dynamic name, that can accept it by reference
     */
    public const string IS_DYNAMIC_CALL_ARG_VAR = 'is_dynamic_call_arg_var';

    public const string IS_BEING_ASSIGNED = 'is_being_assigned';

    public const string IS_ASSIGN_OP_VAR = 'is_assign_op_var';

    public const string IS_ASSIGN_REF_EXPR = 'is_assign_ref_expr';

    public const string IS_MULTI_ASSIGN = 'is_multi_assign';

    /**
     * The assigned variable used in its own compared value, e.g. the 2nd $value in $value = $value !== false
     */
    public const string IS_ASSIGN_VAR_IN_COMPARISON = 'is_assign_var_in_comparison';

    public const string IS_IN_LOOP_OR_SWITCH = 'is_in_loop';

    public const string IS_VARIABLE_LOOP = 'is_variable_loop';

    /**
     * Names of variables assigned anywhere in the outermost loop the if is in
     */
    public const string LOOP_ASSIGNED_VARIABLE_NAMES = 'loop_assigned_variable_names';

    /**
     * Variable assigns above the if in their order, with true for those in a branch that might not be run
     */
    public const string ASSIGNS_ABOVE_IF = 'assigns_above_if';

    public const string IS_IN_IF = 'is_in_if';

    public const string IS_UNSET_VAR = 'is_unset_var';

    public const string IS_ISSET_VAR = 'is_isset_var';

    public const string IS_ARRAY_IN_ATTRIBUTE = 'is_array_in_attribute';

    public const string IS_CLOSURE_IN_ATTRIBUTE = 'is_closure_in_attribute';

    /**
     * PHP 8.5 allows closures in constant expressions, but not arrow functions
     */
    public const string IS_CLOSURE_IN_CONST_EXPR = 'is_closure_in_const_expr';

    public const string IS_STATICCALL_CLASS_NAME = 'is_staticcall_class_name';

    public const string IS_FUNCCALL_NAME = 'is_funccall_name';

    public const string IS_CONSTFETCH_NAME = 'is_constfetch_name';

    public const string IS_NEW_INSTANCE_NAME = 'is_new_instance_name';

    public const string IS_ARG_VALUE = 'is_arg_value';

    public const string IS_UNPACKED_ARG_VALUE = 'is_unpacked_arg_value';

    public const string IS_PARAM_VAR = 'is_param_var';

    public const string IS_PARAM_DEFAULT = 'is_param_default';

    public const string IS_INCREMENT_OR_DECREMENT = 'is_increment_or_decrement';

    public const string IS_RIGHT_AND = 'is_right_and';

    public const string IS_CLASS_EXTENDS = 'is_class_extends';

    public const string IS_CLASS_IMPLEMENT = 'is_class_implement';

    /**
     * String in the text passed to __(), the key of its translation
     */
    public const string IS_TRANSLATED_TEXT = 'is_translated_text';

    public const string FROM_FUNC_CALL_NAME = 'from_func_call_name';

    public const string INSIDE_ARRAY_DIM_FETCH = 'inside_array_dim_fetch';

    public const string IS_USED_AS_ARG_BY_REF_VALUE = 'is_used_as_arg_by_ref_value';

    public const string IS_FIRST_LEVEL_STATEMENT = 'first_level_stmt';

    public const string IS_DEFAULT_PROPERTY_VALUE = 'is_default_property_value';

    public const string IS_CLASS_CONST_VALUE = 'is_default_class_const_value';

    /**
     * Array callable kept as data, not converted to first class callable,
     * e.g. 'callback'/'factory' keyed array item, Definition::setFactory() argument, event handler, or with() on a mock
     */
    public const string IS_ARRAY_AS_STRING_CALLABLE = 'is_array_as_string_callable';

    public const string IS_INSIDE_BYREF_FUNCTION_LIKE = 'is_inside_byref_function_like';

    public const string CLASS_CONST_FETCH_NAME = 'class_const_fetch_name';

    public const string PHP_VERSION_CONDITIONED = 'php_version_conditioned';

    public const string HAS_CLOSURE_WITH_VARIADIC_ARGS = 'has_closure_with_variadic_args';

    public const string IS_IN_TRY_BLOCK = 'is_in_try_block';

    public const string NEWLINE_ON_FLUENT_CALL = 'newline_on_fluent_call';

    /**
     * The arg value is passed to a parameter whose type does not accept a Closure,
     * e.g. an array callable passed to a "string|array|null" parameter
     */
    public const string IS_ARG_NOT_ACCEPTING_CLOSURE = 'is_arg_not_accepting_closure';

    /**
     * The array is passed to a parameter that accepts only a callable, e.g. usort($items, ['SomeClass', 'sort'])
     */
    public const string IS_ARG_FOR_CALLABLE_PARAM = 'is_arg_for_callable_param';

    /**
     * The array is returned from a function-like whose native return type does not accept a Closure,
     * e.g. a "return [$this, 'method'];" in a method returning "array"
     */
    public const string IS_RETURN_NOT_ACCEPTING_CLOSURE = 'is_return_not_accepting_closure';

    /**
     * The array is returned from a function-like whose native return type is "callable" or "?callable"
     */
    public const string IS_RETURN_FOR_CALLABLE_TYPE = 'is_return_for_callable_type';

    /**
     * Closure or arrow function with rebound $this, e.g. (fn () => ...)->call($object)
     */
    public const string IS_REBOUND_CLOSURE = 'is_rebound_closure';

    /**
     * Closure or arrow function kept as a value, e.g. in an array or a ternary, its caller can pass more args than it declares
     */
    public const string IS_CLOSURE_WITH_UNKNOWN_CALLER = 'is_closure_with_unknown_caller';

    /**
     * Arrow function passed as preg_replace_callback() callback, that must return string
     */
    public const string IS_STRING_CALLBACK = 'is_string_callback';

    /**
     * Subject of the switch a case belongs to, to refresh the case scope with its narrowing
     */
    public const string SWITCH_SUBJECT = 'switch_subject';

    /**
     * Expression iterated by the foreach a key variable comes from
     */
    public const string FOREACH_KEY_ITERATED_EXPR = 'foreach_key_iterated_expr';
}
