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
                    <th scope="row">{index}</th>
                    <td>{item.level}</td>
                    <td>{item.requirement}</td>
                    <td>{item.notification}</td>
                    <td>{item.setTag}</td>
                    <td>{item.manualLevel ? 'Да' : 'Нет'}</td>
                    <td>{item.reward}</td>
                    <td>{item.countReferral}</td>
                    <td>{item.depositAmount}</td>
                    <td>{item.existTag}</td>
                    <td>
                        <button type="button"
                                className="btn btn-info btn-sm"
                                onClick={() => editAction(parseInt(item.id, 10))}>Редактировать
                        </button>
                    </td>
                </tr>;
            })
        }
        </tbody>
    </table>;
}