export function Table({columns, items, deleteAction, editAction}) {
    return <table className="table">
        <thead>
        <tr>
            {
                columns.map((column, index) => {
                    return <th key={index} scope="col">{column.name}</th>
                })
            }
        </tr>
        </thead>
        <tbody>
        {
            items.map((item, index) => {
                return <tr key={index}>
                    <th scope="row">{index + 1}</th>
                    <td>{item.tag}</td>
                    <td>{item.numberReferrals}</td>
                    <td>{item.balance}</td>
                    <td>
                        <button type="button"
                                className="btn btn-info btn-sm"
                                onClick={() => editAction(parseInt(item.id, 10))}>Редактировать
                        </button>
                        <button type="button"
                                className="btn btn-danger btn-sm"
                                onClick={() => deleteAction(parseInt(item.id, 10))}>Удалить
                        </button>
                    </td>
                </tr>;
            })
        }
        </tbody>
    </table>;
}